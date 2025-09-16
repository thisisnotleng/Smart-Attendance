from flask import Flask, request, jsonify
import gspread
from oauth2client.service_account import ServiceAccountCredentials
import datetime
import json
import os
import pymysql
from googleapiclient.discovery import build
import requests
from datetime import datetime as dt
from dotenv import load_dotenv
load_dotenv()

app = Flask(__name__)


DB_CONFIG = {
    'host': os.getenv('DB_HOST'),
    'user': os.getenv('DB_USER'),
    'password': os.getenv('DB_PASSWORD'),
    'database': os.getenv('DB_NAME'),
    'charset': 'utf8mb4',
    'cursorclass': pymysql.cursors.DictCursor
}

# Your personal Google account email address

PERSONAL_ACCOUNT_EMAIL = os.getenv("PERSONAL_ACCOUNT_EMAIL")


def remove_duplicate_attendance(attendance_data):
    seen_students = set()
    cleaned_data = []

    for record in reversed(attendance_data):
        student_id = record['studentid']

        if student_id not in seen_students:
            cleaned_data.append(record)
            seen_students.add(student_id)

    cleaned_data.reverse()
    return cleaned_data


def get_course_name(course_id):
    connection = None
    try:
        connection = pymysql.connect(**DB_CONFIG)
        cursor = connection.cursor()

        query = "SELECT title FROM course_details WHERE id = %s"
        cursor.execute(query, (course_id,))
        result = cursor.fetchone()
        if result:
            return result['title']
        else:
            return course_id

    except pymysql.MySQLError as err:
        print(f"Error: {err}")
        return course_id
    finally:
        if connection:
            cursor.close()
            connection.close()


def get_shared_count(sheet_name, email):
    connection = None
    try:
        connection = pymysql.connect(**DB_CONFIG)
        cursor = connection.cursor()

        query = "SELECT shared_count FROM shared_record WHERE sheet_name = %s AND email = %s"
        cursor.execute(query, (sheet_name, email))
        result = cursor.fetchone()

        if result:
            return result['shared_count']
        else:
            return -1  # Indicate that the record doesn't exist

    except pymysql.MySQLError as err:
        print(f"Error: {err}")
        return -1
    finally:
        if connection:
            cursor.close()
            connection.close()


def increment_shared_count(sheet_name, email):
    connection = None
    try:
        connection = pymysql.connect(**DB_CONFIG)
        cursor = connection.cursor()

        count = get_shared_count(sheet_name, email)

        if count == -1:  # if record not found
            query = "INSERT INTO shared_record (sheet_name, email, shared_count) VALUES (%s, %s, 1)"
            cursor.execute(query, (sheet_name, email))
        else:
            query = "UPDATE shared_record SET shared_count = %s WHERE sheet_name = %s AND email = %s"
            cursor.execute(query, (count + 1, sheet_name, email))

        connection.commit()
    except pymysql.MySQLError as err:
        print(f"Error: {err}")
    finally:
        if connection:
            cursor.close()
            connection.close()


def get_faculty_email(id):
    connection = None

    try:
        connection = pymysql.connect(**DB_CONFIG)
        cursor = connection.cursor()
        
        query = "SELECT email FROM faculty_details WHERE id = %s"
        cursor.execute(query, (id))
        result = cursor.fetchone()
        return(result['email'])
    except pymysql.MySQLError as err:
        print(f"Error: {err}")
        return ("Error While Fetching Email")
    finally:
        if connection:
            cursor.close()
            connection.close()



def get_google_sheet(class_name, faculty_id):
    scope = ['https://spreadsheets.google.com/feeds', 'https://www.googleapis.com/auth/drive']
    creds = ServiceAccountCredentials.from_json_keyfile_name(
        '/secrets/google-credentials.json', scope)
    client = gspread.authorize(creds)
    drive_service = build('drive', 'v3', credentials=creds)

    today = datetime.datetime.now()
    month_year = today.strftime("%B %Y")
    sheet_name = month_year
    date_header = today.strftime("%a %d")
    # date_header = ('Tue 8')
    faculty_email = get_faculty_email(faculty_id)

    course_name = get_course_name(class_name)

    try:
        print(f"Trying to open the spreadsheet: {course_name}")
        spreadsheet = client.open(course_name)
        print(f"Spreadsheet {course_name} found.")

        # Check if the sheet has already been shared
        shared_count = get_shared_count(course_name, PERSONAL_ACCOUNT_EMAIL)
        if shared_count == -1 or shared_count == 0:
            # Share the spreadsheet with your personal account
            permission = {
                'type': 'user',
                'role': 'writer',  # or 'reader' if you only need viewing access
                'emailAddress': PERSONAL_ACCOUNT_EMAIL
            }
            drive_service.permissions().create(fileId=spreadsheet.id, body=permission).execute()
            increment_shared_count(course_name, PERSONAL_ACCOUNT_EMAIL)
            print(f"Spreadsheet shared with {PERSONAL_ACCOUNT_EMAIL}")
        else:
            print(f"Spreadsheet already shared with {PERSONAL_ACCOUNT_EMAIL}, skipping.")
        
        
        # faculty_email = get_faculty_email(faculty_id)
        # Check if the sheet has already been shared
        shared_teacher_count = get_shared_count(course_name, faculty_email)
        if shared_teacher_count == -1 or shared_teacher_count == 0:
            # Share the spreadsheet with your personal account
            permission = {
                'type': 'user',
                'role': 'writer',  # or 'reader' if you only need viewing access
                'emailAddress': faculty_email
            }
            drive_service.permissions().create(fileId=spreadsheet.id, body=permission).execute()
            increment_shared_count(course_name, faculty_email)
            print(f"Spreadsheet shared with {faculty_email}")
        else:
            print(f"Spreadsheet already shared with {faculty_email}, skipping.")

    except gspread.SpreadsheetNotFound:
        print(f"Spreadsheet with name {course_name} not found. Creating a new one.")
        spreadsheet = client.create(course_name)
        print(f"New spreadsheet created: {course_name}")
        print(f"New Spreadsheet URL: {spreadsheet.url}")

        # Share the spreadsheet with your personal account
        permission = {
            'type': 'user',
            'role': 'writer',  # or 'reader' if you only need viewing access
            'emailAddress': PERSONAL_ACCOUNT_EMAIL
        }
        drive_service.permissions().create(fileId=spreadsheet.id, body=permission).execute()
        increment_shared_count(course_name, PERSONAL_ACCOUNT_EMAIL)
        print(f"Spreadsheet shared with {PERSONAL_ACCOUNT_EMAIL}")


        # Share the spreadsheet with Teacher
        permission_teacher = {
            'type': 'user',
            'role': 'writer',  # or 'reader' if you only need viewing access
            'emailAddress': faculty_email
        }
        drive_service.permissions().create(fileId=spreadsheet.id, body=permission_teacher).execute()
        increment_shared_count(course_name, faculty_email)
        print(f"Spreadsheet shared with {faculty_email}")

    try:
        print(f"Trying to open the worksheet: {sheet_name}")
        sheet = spreadsheet.worksheet(sheet_name)
        print(f"Worksheet {sheet_name} found.")
    except gspread.WorksheetNotFound:
        print(f"Worksheet {sheet_name} not found. Adding it.")
        sheet = spreadsheet.add_worksheet(title=sheet_name, rows="100", cols="20")
        print(f"Worksheet {sheet_name} added.")
        populate_students(sheet, class_name)

    return sheet, date_header


def populate_students(sheet, class_name):
    try:
        connection = pymysql.connect(**DB_CONFIG)
        cursor = connection.cursor()

        query_student_ids = "SELECT student_id FROM course_registration WHERE course_id = %s"
        cursor.execute(query_student_ids, (class_name,))
        student_ids = cursor.fetchall()

        if student_ids:
            student_data = [["NO", "ID", "Name"]]
            for index, student_id_row in enumerate(student_ids):
                student_id = student_id_row['student_id']

                query_student_name = "SELECT name FROM student_details WHERE id = %s"
                cursor.execute(query_student_name, (student_id,))
                student_name_row = cursor.fetchone()

                lenght_student_id = int()

                if student_name_row:
                    student_name = student_name_row['name']
                    student_data.append([index + 1, str(student_id).zfill(5), student_name])
                else:
                    student_data.append([index + 1, str(student_id), "Name Not Found"])

            sheet.update(values=student_data, range_name="A1:C" + str(len(student_data)))
        connection.commit()

    except pymysql.MySQLError as err:
        print(f"Error: {err}")
    finally:
        if connection:
            cursor.close()
            connection.close()


# def find_faculty_id(data):
#     return data['attendance'][0]['facultyid']


@app.route('/update_attendance', methods=['POST'])
def update_attendance():
    data = request.get_json()
    print("Received Data:", json.dumps(data, indent=4))

    if not data or 'attendance' not in data:
        return jsonify({"status": "error", "message": "Invalid data"}), 400

    class_name = data['attendance'][0]['courseid']
    facultyid = data['attendance'][0]['facultyid']
    student_attendance = data['attendance']
    cleaned_attendance = remove_duplicate_attendance(student_attendance)
    print("Cleaned Attendance Data:", json.dumps(cleaned_attendance, indent=4))



    # Open the sheet (sheet name is still based on current month/year)
    sheet, _ = get_google_sheet(class_name, facultyid)
    headers = sheet.row_values(1)  # First row headers like NO, ID, Name, Mon 05, Tue 06, etc.
    student_ids = sheet.col_values(2)  # Column B (student IDs)

    for record in cleaned_attendance:
        student_id = record.get('studentid')
        attendance_status = record.get('status')
        ondate_str = record.get('ondate')

        # Parse and format ondate to match header format (e.g., "Thu 06")
        try:
            ondate = datetime.datetime.strptime(ondate_str, "%Y-%m-%d")
            date_header = ondate.strftime("%a %d")
        except Exception as e:
            print(f"Error parsing date '{ondate_str}' for student {student_id}: {e}")
            continue

        # Ensure the date header exists in the first row
        if date_header in headers:
            col_index = headers.index(date_header) + 1  # Google Sheets is 1-indexed
            print(f"Date header '{date_header}' found in column {col_index}")
        else:
            col_index = len(headers) + 1
            sheet.update_cell(1, col_index, date_header)
            headers.append(date_header)
            print(f"Date header '{date_header}' added to column {col_index}")

        # # Only mark attendance if status is 'YES'
        # if attendance_status == 'YES':
        #     if student_id in student_ids:
        #         row_index = student_ids.index(student_id) + 1
        #         sheet.update_cell(row_index, col_index, attendance_status)
        #         print(f"Marked attendance for student {student_id} on {date_header}")
        #     else:
        #         print(f"Student {student_id} not found in sheet, trying to populate.")
        #         populate_students(sheet, class_name)

        #         student_ids = sheet.col_values(2)  # Refresh student list
        #         if student_id in student_ids:
        #             row_index = student_ids.index(student_id) + 1
        #             sheet.update_cell(row_index, col_index, attendance_status)
        #             print(f"Updated attendance for newly added student {student_id} on {date_header}")
        #         else:
        #             print(f"Error: Student {student_id} still not found after populating.")
        # else:
        #     print(f"Student {student_id} attendance status is not 'YES', skipping.")

        # Only mark attendance if status is 'YES' or handle 'NO'
        if attendance_status == 'YES':
            if student_id in student_ids:
                row_index = student_ids.index(student_id) + 1
                sheet.update_cell(row_index, col_index, attendance_status)
                print(f"Marked attendance for student {student_id} on {date_header}")
            else:
                print(f"Student {student_id} not found in sheet, trying to populate.")
                populate_students(sheet, class_name)

                student_ids = sheet.col_values(2)  # Refresh student list
                if student_id in student_ids:
                    row_index = student_ids.index(student_id) + 1
                    sheet.update_cell(row_index, col_index, attendance_status)
                    print(f"Updated attendance for newly added student {student_id} on {date_header}")
                else:
                    print(f"Error: Student {student_id} still not found after populating.")
        elif attendance_status == 'NO':
            if student_id in student_ids:
                row_index = student_ids.index(student_id) + 1
                sheet.update_cell(row_index, col_index, "")  # Clear the attendance
                print(f"Cleared attendance for student {student_id} on {date_header}")
            else:
                print(f"Student {student_id} not found in sheet, trying to populate.")
                populate_students(sheet, class_name)

                student_ids = sheet.col_values(2)  # Refresh student list
                if student_id in student_ids:
                    row_index = student_ids.index(student_id) + 1
                    sheet.update_cell(row_index, col_index, "")  # Clear the attendance
                    print(f"Cleared attendance for newly added student {student_id} on {date_header}")
                else:
                    print(f"Error: Student {student_id} still not found after populating.")
        else:
            print(f"Student {student_id} attendance status is not 'YES' or 'NO', skipping.")


    return jsonify({"status": "success", "message": "Attendance updated successfully"})




# NOTIFY PARENTS APP




# Function to get the parent's Telegram chat ID based on student ID
def get_parent_chat_id(student_id):
    try:
        # Connect to the database using pymysql
        conn = pymysql.connect(**DB_CONFIG)
        cursor = conn.cursor()

        # Query to fetch the parent's Telegram chat ID
        cursor.execute("SELECT telegram_chat_id FROM parent_details WHERE student_id = %s", (student_id,))
        result = cursor.fetchone()

        cursor.close()
        conn.close()

        if result:
            return result['telegram_chat_id']
        else:
            return False  # Return None if no parent is found

    except pymysql.MySQLError as err:
        print(f"Database error: {err}")
        return None  # Return None if there's a database error

# Function to send a Telegram message to the parent
def send_telegram_notification(chat_id, message, bot_token):
    url = f"https://api.telegram.org/bot{bot_token}/sendMessage"
    payload = {
        'chat_id': chat_id,
        'text': message
    }
    response = requests.post(url, data=payload)
    return response.json()

def get_student_name(id):
    try:
        # Connect to the database using pymysql
        conn = pymysql.connect(**DB_CONFIG)
        cursor = conn.cursor()

        # Query to fetch the student's name
        cursor.execute("SELECT name FROM student_details WHERE id = %s", (id,))
        result = cursor.fetchone()

        cursor.close()
        conn.close()

        if result:
            return result['name']
        else:
            return 'Nothing found'  # Return None if no student is found

    except pymysql.MySQLError as err:
        print(f"Database error: {err}")
        return 'Database Error'  # Return None if there's a database error
    


def get_current_time():
    # Get the current time and format it as HH:MM:SS
    current_time = dt.now().strftime("%H:%M:%S")
    return current_time

# Endpoint to receive student data and send notifications
@app.route('/notifyParents', methods=['POST'])
def notify_parents():
    # Get the student data sent from the client
    student_data = request.get_json()

    # Print the received student data to see what is coming in the request
    print("Received student data:", student_data)  # This will print the data in the terminal/logs

    # Telegram bot token
    bot_token = os.getenv("BOT_TOKEN")  # Replace with your actual bot token
    student_attendance = student_data['attendance']
    cleaned_attendance = remove_duplicate_attendance(student_attendance)

    # Iterate through each student and send a notification
    for student in cleaned_attendance:
        # Make sure to access the student data using integer indices
        student_id = student['studentid']  # rollno is at index 1
        student_name = get_student_name(student_id)  # name is at index 2
        attended = student['status']  # attended status is at index 3 (1 for present, 0 for absent)
        ondate = student['ondate']  # session start date from metadata (or any other relevant date)
        currentTime = get_current_time()
        
        # Get the parent's Telegram chat ID
        parent_chat_id = get_parent_chat_id(student_id)

        if parent_chat_id:  # Check if parent_chat_id is not None
            if attended == 'YES':
                # If the parent is found, send the notification
                message = f"កូនរបស់បងឈ្មោះ: {student_name} (អត្តលេខ: {student_id}), ត្រូវបានចុះវត្តមាននៅថ្ងៃទី {ondate} នៅម៉ោង {currentTime}."
                response = send_telegram_notification(parent_chat_id, message, bot_token)
                print(f"Notification sent to parent of student {student_name}: {response}")
            else:
                print("This is just an absent student.")
        else:
            # If no parent is found, print a message
            print(f"No parent found for Student ID {student_id} ({student_name}).")

    return jsonify({"status": "success", "message": "Notifications processed."})







if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)
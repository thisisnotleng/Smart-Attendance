import telegram
from telegram.ext import Application, CommandHandler, MessageHandler, filters, ConversationHandler
import pymysql
import os
from dotenv import load_dotenv
load_dotenv()

# Replace with your bot token and manager username

BOT_TOKEN = os.getenv('BOT_TOKEN')



# Replace this with the actual group chat ID obtained manually
GROUP_CHAT_ID = "YOUR_GROUP_CHAT_ID"  # Manually obtained group chat ID

DB_CONFIG = {
    'host': os.getenv('DB_HOST'),
    'user': os.getenv('DB_USER'),
    'password': os.getenv('DB_PASSWORD'),
    'database': os.getenv('DB_NAME'),
    'charset': 'utf8mb4',
    'cursorclass': pymysql.cursors.DictCursor
}
# Conversation states
STUDENT_ID = 0

# Start command
async def start(update, context):
    await context.bot.send_message(chat_id=update.effective_chat.id, text="សូមស្វាគមន៍! សូមបញ្ចូល /capID ដើម្បីចាប់ផ្ដើម.")

# /capID command
async def cap_id(update, context):
    await update.message.reply_text("សូមវាយបញ្ចូលអត្តលេខកូនរបស់លោកអ្នក:")
    return STUDENT_ID

# Handle the student's ID
async def get_student_id(update, context):
    student_id = update.message.text
    context.user_data["student_id"] = student_id
    group_chat_id = update.message.chat.id  # Capture the group chat ID dynamically

    try:
        # Connect to the database
        mydb = pymysql.connect(**DB_CONFIG)  # unpack the dictionary
        mycursor = mydb.cursor()

        # Fetch student details from the database using student ID
        mycursor.execute("SELECT name FROM student_details WHERE id = %s", (student_id,))
        result = mycursor.fetchone()

        if result:
            student_name = result["name"]
            context.user_data["student_name"] = student_name

            # Record the student's information and group chat ID in the database
            # Save the student ID, student name, and the group's chat ID to parent_details table
            mycursor.execute(
                "INSERT INTO parent_details (student_id, parent_name, telegram_chat_id) VALUES (%s, %s, %s)",
                (student_id, student_name, group_chat_id),  # Use dynamically captured group chat ID
            )
            mydb.commit()

            # Send confirmation message
            await update.message.reply_text(f"កូនរបស់អ្នកឈ្មោះ {student_name} នឹងត្រូវបានជូនដំណឹងរាល់ពេលហៅវត្តមាន!")
        else:
            await update.message.reply_text("អត្តលេខមិនត្រឹមត្រូវ")

    except pymysql.Error as err:
        print(f"Error: {err}")
        await update.message.reply_text("Database កំពុងរវល់")

    finally:
        if 'mydb' in locals() and mydb.open:
            mycursor.close()
            mydb.close()

    return ConversationHandler.END


# Cancel the operation
async def cancel(update, context):
    await update.message.reply_text("ការស្នើសុំបានបញ្ចប់.")
    return ConversationHandler.END

# Main function to start the bot
def main():
    application = Application.builder().token(BOT_TOKEN).build()

    # Define conversation handler
    conv_handler = ConversationHandler(
        entry_points=[CommandHandler("capID", cap_id)],
        states={STUDENT_ID: [MessageHandler(filters.TEXT & ~filters.COMMAND, get_student_id)]},
        fallbacks=[CommandHandler("cancel", cancel)],
    )

    # Add handlers to the application
    application.add_handler(CommandHandler("start", start))
    application.add_handler(conv_handler)

    # Start polling
    application.run_polling()

if __name__ == "__main__":
    main()

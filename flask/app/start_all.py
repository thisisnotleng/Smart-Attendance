import subprocess

# Run create_tables.py first (one-time DB setup)
subprocess.run(["python", "create_tables.py"])

# Run group_create.py in background
subprocess.Popen(["python", "group_create.py"])

# Run the Flask app last (blocking)
subprocess.run(["python", "auto_bot_function.py"])

from flask import Flask, request, jsonify
from flask_cors import CORS
import mysql.connector
from mysql.connector import Error

app = Flask(__name__)
CORS(app)  # Enable Cross-Origin requests for all routes

# Function to establish a database connection
def get_db_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="Healthsystem"
    )

@app.route('/get-disease', methods=['POST'])
def get_disease():
    try:
        # Get symptom data from the request
        data = request.get_json()
        symptom_input = data.get('symptom', '').lower().strip()

        if not symptom_input:
            return jsonify({"error": "Symptom is required."}), 400

        # Split symptoms by comma or space
        keywords = [s.strip() for s in symptom_input.split(',') if s.strip()]
        if not keywords:
            return jsonify({"error": "No valid symptoms provided."}), 400

        # Construct WHERE clause with OR conditions
        where_clause = " OR ".join(["symptoms LIKE %s" for _ in keywords])
        values = ['%' + kw + '%' for kw in keywords]

        # Connect to DB and execute query
        db_connection = get_db_connection()
        cursor = db_connection.cursor(dictionary=True)
        query = f"SELECT keyword, symptoms, treatment FROM symptoms_diseases WHERE {where_clause}"
        cursor.execute(query, values)
        results = cursor.fetchall()

        # Cleanup
        cursor.close()
        db_connection.close()

        if not results:
            return jsonify([])  # Empty list instead of message for frontend compatibility

        return jsonify(results)

    except Error as e:
        return jsonify({"error": str(e)}), 500
    except Exception as e:
        return jsonify({"error": "An unexpected error occurred."}), 500

if __name__ == '__main__':
    app.run(debug=True, host="0.0.0.0", port=5000)

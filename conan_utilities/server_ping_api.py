from flask import Flask, jsonify
import socket

app = Flask(__name__)

# List of servers to ping: (name, ip, port)
servers = [
    ('EPOD SERVER', '172.16.29.90', 8001),
    ('BILLING PORTAL', '172.16.29.74', 8001),
    ('CDIMS PORTAL', '172.16.28.236', 8001),
    ('CONVERTER PORTAL', '172.24.26.142', 8001),
    ('LSC INVENTORY', '172.24.26.142', 9001),
]

def check_port(ip, port):
    try:
        with socket.create_connection((ip, port), timeout=3):
            return True
    except:
        return False

@app.route("/status")
def status():
    result = []
    for name, ip, port in servers:
        is_up = check_port(ip, port)
        result.append({
            "name": name,
            "ip": ip,
            "port": port,
            "status": "up" if is_up else "down"
        })
    return jsonify(result)

if __name__ == "__main__":
    app.run(debug=True)

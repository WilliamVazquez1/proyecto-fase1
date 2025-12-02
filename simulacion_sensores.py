import requests
import random
import time

url = "http://127.0.0.1:8000/api/sensores"  # URL de tu endpoint Laravel

while True:
    data = {
        "temperatura": round(random.uniform(20.0, 30.0), 2),
        "humedad": round(random.uniform(40.0, 70.0), 2),
        "luz": random.randint(100, 1000)
    }

    try:
        response = requests.post(url, json=data)
        if response.status_code == 200:
            print("Datos enviados:", data)
        else:
            print("Error al enviar:", response.text)
    except Exception as e:
        print("Error de conexión:", e)

    time.sleep(5)  # enviar cada 5 segundos

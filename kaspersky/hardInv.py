
import requests
import base64
import uuid
import urllib3
import os
import time
from dotenv import load_dotenv

urllib3.disable_warnings()

load_dotenv(".env")

URL = os.getenv("KSC_URL")
USER = os.getenv("KSC_USER")
PASSWORD = os.getenv("KSC_PASSWORD")
DOMAIN = os.getenv("KSC_DOMAIN")


def b64(valor):
    return base64.b64encode(valor.encode()).decode()


s = requests.Session()
s.verify = False

s.headers.update({
    "Content-Type": "application/json",
    "X-KSC-RequestId": str(uuid.uuid4())
})

# AUTENTICAÇÃO
auth = (
    f'KSCBasic user="{b64(USER)}", '
    f'pass="{b64(PASSWORD)}", '
    f'domain="{b64(DOMAIN)}", internal="0"'
)

r = s.post(
    f"{URL}/Session.StartSession",
    headers={"Authorization": auth},
    json={}
)
r.raise_for_status()

s.headers["X-KSC-Session"] = str(r.json()["PxgRetVal"])

print("Sessão iniciada.")

# EXECUTAR RELATÓRIO 
r = s.post(
    f"{URL}/ReportManager.ExecuteReportAsync",
    json={
        "lReportId": 12,
        "pOptions": {}
    }
)
r.raise_for_status()

request_id = r.json()["strRequestId"]

print("Relatório executado.")
print("Request ID:", request_id)

# BAIXAR RELATÓRIO
xml_bytes = b""

print("\nBaixando relatório...")

while True:

    time.sleep(2)

    r = s.post(
        f"{URL}/ReportManager.ExecuteReportAsyncGetData",
        json={
            "strRequestId": request_id,
            "nChunkSize": 1048576
        }
    )
    r.raise_for_status()

    resultado = r.json()

    dados = resultado.get("pXmlData", "")

    if dados:
        xml_bytes += base64.b64decode(dados)

    restante = resultado.get("nDataSizeRest", 0)

    print("Bytes recebidos:", len(xml_bytes))
    print("Dados restantes:", restante)

    if restante <= 0:
        break

# SALVAR XML
CAMINHO_XML = os.path.join(
    os.path.dirname(os.path.abspath(__file__)),
    "xmlFiles",
    "relatorio_hardware.xml"
)

with open(CAMINHO_XML, "wb") as arquivo:
    arquivo.write(xml_bytes)

print("\nRelatório salvo!")
print("Caminho:", CAMINHO_XML)
print("Tamanho final:", len(xml_bytes), "bytes")



s.close()

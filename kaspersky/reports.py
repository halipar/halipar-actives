
import requests
import base64
import uuid
import urllib3
import os
import json

from dotenv import load_dotenv

# =====================================================
# CAMINHOS E CONFIGURAÇÕES
# =====================================================

DIRETORIO_SCRIPT = os.path.dirname(os.path.abspath(__file__))
DIRETORIO_PROJETO = os.path.dirname(DIRETORIO_SCRIPT)

load_dotenv(os.path.join(DIRETORIO_PROJETO, ".env"))

URL = os.getenv("KSC_URL")
USER = os.getenv("KSC_USER")
PASSWORD = os.getenv("KSC_PASSWORD")
DOMAIN = os.getenv("KSC_DOMAIN")

urllib3.disable_warnings(urllib3.exceptions.InsecureRequestWarning)

if not all([URL, USER, PASSWORD, DOMAIN]):
    raise ValueError("Verifique as configurações do arquivo .env")

URL = URL.rstrip("/")

if not URL.endswith("/api/v1.0"):
    URL += "/api/v1.0"

# =====================================================
# CONEXÃO COM O KASPERSKY
# =====================================================

session = requests.Session()
session.verify = False

user_b64 = base64.b64encode(USER.encode()).decode()
password_b64 = base64.b64encode(PASSWORD.encode()).decode()
domain_b64 = base64.b64encode(DOMAIN.encode()).decode()

headers = {
    "Authorization": (
        f'KSCBasic user="{user_b64}", '
        f'pass="{password_b64}", '
        f'domain="{domain_b64}", '
        'internal="0"'
    ),
    "X-KSC-RequestId": str(uuid.uuid4()),
    "Content-Type": "application/json"
}

# =====================================================
# AUTENTICAÇÃO
# =====================================================

print("\nCONECTANDO AO KASPERSKY...")

resposta = session.post(
    f"{URL}/Session.StartSession",
    headers=headers
)

resposta.raise_for_status()

dados = resposta.json()

if "PxgError" in dados:
    raise Exception(dados["PxgError"])

token = dados["PxgRetVal"]

session.headers.update({
    "X-KSC-Session": token
})

print("Conexão estabelecida com sucesso!")

# =====================================================
# LISTAR RELATÓRIOS
# =====================================================

print("\nCONSULTANDO RELATÓRIOS CADASTRADOS...")

resposta = session.post(
    f"{URL}/ReportManager.EnumReports",
    json={}
)

resposta.raise_for_status()

dados = resposta.json()

print("\nRESPOSTA COMPLETA:")
print(json.dumps(dados, indent=4, ensure_ascii=False))

if "PxgError" in dados:
    raise Exception(dados["PxgError"])

relatorios = dados.get("PxgRetVal", [])

# =====================================================
# EXIBIR RELATÓRIOS
# =====================================================

print("\n==========================================")
print(" RELATÓRIOS CADASTRADOS NO KASPERSKY")
print("==========================================")

if not relatorios:
    print("Nenhum relatório encontrado.")
else:
    for item in relatorios:
        relatorio = item.get("value", {})

        print(
            f"\nID: {relatorio.get('RPT_ID')}"
            f"\nNome: {relatorio.get('RPT_DN')}"
            f"\nTipo: {relatorio.get('RPT_TYPE')}"
        )

print("\n==========================================")
print(f"Total de relatórios: {len(relatorios)}")
print("==========================================")

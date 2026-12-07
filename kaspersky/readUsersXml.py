
import xml.etree.ElementTree as ET
import json
import os


# =====================================================
# CAMINHOS
# =====================================================

DIRETORIO_SCRIPT = os.path.dirname(os.path.abspath(__file__))

ARQUIVO_XML = os.path.join(
    DIRETORIO_SCRIPT,
    "xmlFiles",
    "relatorio_users.xml"
)

ARQUIVO_JSON = os.path.join(
    DIRETORIO_SCRIPT,
    "jsonFiles",
    "users_ksc.json"
)

print("===================================")
print("LEITURA DO RELATÓRIO KASPERSKY")
print("===================================")

print("XML:", ARQUIVO_XML)
print("XML existe:", os.path.exists(ARQUIVO_XML))

# =====================================================
# CAMPOS
# =====================================================

fields = [
    "admin_server",
    "group",
    "dns_name",
    "dns_domain",
    "device",
    "status",
    "name",
    "email",
    "dept",
    "brand",
    "manager",
    "phone",
    "cellphone"
]

sumfields = [
    "devices",
    "users",
    "active_users",
    "inactive_users"
]

# =====================================================
# VERIFICAR XML
# =====================================================

if not os.path.exists(ARQUIVO_XML):
    raise FileNotFoundError(
        f"Arquivo XML não encontrado: {ARQUIVO_XML}"
    )

if os.path.getsize(ARQUIVO_XML) == 0:
    raise Exception("O arquivo XML está vazio!")

# =====================================================
# LER XML
# =====================================================

try:
    doc_xml = ET.parse(ARQUIVO_XML)
    raiz_doc = doc_xml.getroot()

except ET.ParseError as erro:
    raise Exception(f"Erro ao interpretar XML: {erro}")

print("XML carregado!")
print("Elemento raiz:", raiz_doc.tag)

# =====================================================
# LOCALIZAR RECORDS
# =====================================================

def tratar_tag(elemento):

    #Remove possíveis namespaces das tags XML.
  
    return elemento.tag.split("}")[-1]


secao = None

for elemento in raiz_doc.iter():
    if tratar_tag(elemento) == "records":
        secao = elemento
        break

if secao is None:
    raise Exception(
        "A seção <records> não foi encontrada no XML."
    )

# =====================================================
# EXTRAIR COMPUTADORES
# =====================================================

pcs = []

for registro in secao:

    if tratar_tag(registro) != "record":
        continue

    values = [
        campo_xml.get("value", "").strip()
        for campo_xml in registro
        if tratar_tag(campo_xml) == "field"
    ]

    if len(values) != len(fields):

        print(
            f"Registro ignorado: esperado {len(fields)} campos, "
            f"encontrados {len(values)}."
        )

        continue

    pc = dict(zip(fields, values))


    # Converter strings vazias em None
    for field in pc:

        if pc[field] == "":
            pc[field] = None

    pcs.append(pc)

# =====================================================
# SALVAR JSON
# =====================================================

with open(ARQUIVO_JSON, "w", encoding="utf-8") as file:

    json.dump(
        pcs,
        file,
        ensure_ascii=False,
        indent=4
    )

# =====================================================
# RESULTADO
# =====================================================

print("\n===================================")
print("LEITURA CONCLUÍDA!")
print("===================================")

print("Computadores encontrados:", len(pcs))
print("Arquivo JSON:", ARQUIVO_JSON)

print("Tamanho JSON:", os.path.getsize(ARQUIVO_JSON), "bytes")

# Exibir primeiro computador
if pcs:

    print("\nPrimeiro computador encontrado:")

    print(
        json.dumps(
            pcs[0],
            ensure_ascii=False,
            indent=4
        )
    )

else:

    print("\nATENÇÃO: Nenhum computador foi encontrado.")

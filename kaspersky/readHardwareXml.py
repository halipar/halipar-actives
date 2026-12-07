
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
    "relatorio_hardware.xml"
)

ARQUIVO_JSON = os.path.join(
    DIRETORIO_SCRIPT,
    "jsonFiles",
    "pcs_ksc.json"
)

print("===================================")
print("LEITURA DO RELATÓRIO KASPERSKY")
print("===================================")

print("XML:", ARQUIVO_XML)
print("XML existe:", os.path.exists(ARQUIVO_XML))

# =====================================================
# CAMPOS
# =====================================================

campos = [
    "admin_server",
    "grupo",
    "device_name",
    "motherboard",
    "cpu",
    "memory_mb",
    "storage_details",
    "total_gb",
    "available_gb",
    "video_adapter",
    "network_controller",
    "sound_card",
    "optical_drive",
    "monitor",
    "ip_address"
]

campos_numericos = [
    "memory_mb",
    "total_gb",
    "available_gb"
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

computadores = []

for registro in secao:

    if tratar_tag(registro) != "record":
        continue

    valores = [
        campo_xml.get("value", "").strip()
        for campo_xml in registro
        if tratar_tag(campo_xml) == "field"
    ]

    if len(valores) != len(campos):

        print(
            f"Registro ignorado: esperado {len(campos)} campos, "
            f"encontrados {len(valores)}."
        )

        continue

    computador = dict(zip(campos, valores))

    # Converter campos numéricos
    for campo in campos_numericos:

        valor = computador[campo]

        if valor:
            try:
                computador[campo] = int(valor)
            except ValueError:
                computador[campo] = None
        else:
            computador[campo] = None

    # Converter strings vazias em None
    for campo in computador:

        if computador[campo] == "":
            computador[campo] = None

    computadores.append(computador)

# =====================================================
# SALVAR JSON
# =====================================================

with open(ARQUIVO_JSON, "w", encoding="utf-8") as arquivo:

    json.dump(
        computadores,
        arquivo,
        ensure_ascii=False,
        indent=4
    )

# =====================================================
# RESULTADO
# =====================================================

print("\n===================================")
print("LEITURA CONCLUÍDA!")
print("===================================")

print("Computadores encontrados:", len(computadores))
print("Arquivo JSON:", ARQUIVO_JSON)

print("Tamanho JSON:", os.path.getsize(ARQUIVO_JSON), "bytes")

# Exibir primeiro computador
if computadores:

    print("\nPrimeiro computador encontrado:")

    print(
        json.dumps(
            computadores[0],
            ensure_ascii=False,
            indent=4
        )
    )

else:

    print("\nATENÇÃO: Nenhum computador foi encontrado.")

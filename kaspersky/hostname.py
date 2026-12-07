
import requests
import base64
import uuid
import urllib3
import os
import time
from dotenv import load_dotenv
import json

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

# authentication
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

#run report

r = s.post(
    f"{URL}/HostGroup.FindHosts",
    json={
        "wstrFilter": "",
        "vecFieldsToReturn": [
            "KLHST_WKS_HOSTNAME",
            "KLHST_WKS_DN"
        ],
        "vecFieldsToOrder": [],
        "pParams": {
            "KLGRP_FIND_FROM_CUR_VS_ONLY": True
        },
        "lMaxLifeTime": 3600
    }
)

r.raise_for_status()

hn = r.json()
strAccessor = hn["strAccessor"]

# get host count

r = s.post(
    f"{URL}/ChunkAccessor.GetItemsCount",
    json={
        "strAccessor": strAccessor
    }
)

r.raise_for_status()

amount = r.json()["PxgRetVal"]

print(f"Computadores encontrados: {amount}")

pcs = []

start = 0
chunk_size = 100

try:
    while start < amount:
        r = s.post(
            f"{URL}/ChunkAccessor.GetItemsChunk",
            json={
                "strAccessor": strAccessor,
                "nStart": start,
                "nCount": chunk_size
            }
        )
        
        r.raise_for_status()
        
        result = r.json()
        hosts = result["pChunk"]["KLCSP_ITERATOR_ARRAY"]
        
        for host in hosts:
            data = host["value"]
            
            pcs.append({
                "hostname": data.get("KLHST_WKS_HOSTNAME"),
                "device_name": data.get("KLHST_WKS_DN")
            })
            
        start+=chunk_size
finally:
    r = s.post(
        f"{URL}/ChunkAccessor.Realease",
        json={
            "strAccessor": strAccessor
        }
    )
    
    r.raise_for_status()

#save json file

def save_host_json(pcs):
    
    json_path = os.path.join(
        os.path.dirname(os.path.abspath(__file__)),
        "jsonFiles",
        "hostname.json"
    )
    
    with open(json_path, "w", encoding="utf-8") as file:
        json.dump(
            pcs,
            file,
            indent=4,
            ensure_ascii=False
            
        )
        
        print(f"Arquivo JSON salvo em: {json_path}")
        

save_host_json(pcs)
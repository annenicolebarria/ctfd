import requests
import random
import time

# ✅ Correct Form Submit URL
FORM_URL = "https://docs.google.com/forms/d/19KoD2LgIzebgOpJ7WfniSVsKsyn2FbrVWCfk-BriZDU/formResponse"

# --- Helper functions ---
def make_person():
    first = random.choice(["Alex", "Maria", "John", "Ella", "Mark", "Sofia", "Paolo", "Jasmine"])
    last = random.choice(["Santos", "Lopez", "Dela Cruz", "Reyes", "Villanueva", "Garcia", "Torres"])
    return f"{first} {last}"

def make_email(name):
    handle = name.lower().replace(" ", "")
    return f"{handle}{random.randint(100,999)}@gmail.com"

# --- Build payload ---
def build_payload():
    name = make_person()
    return {
        # Basic info
        "entry.1308625384": make_email(name),             # Email
        "entry.1390478037": name,                         # Full Name
        "entry.1814678107": str(random.randint(18, 55)),  # Age
        "entry.766901291": random.choice(["Male", "Female", "Prefer not to say"]),  # Sex
        "entry.920759611": random.choice(["Pet Owner", "IT Expert"]),                # Respondent

        # Example: Add one Likert question to test
        "entry.1730602577": str(random.randint(3, 5)),  # "1. The system accurately manages aquarium oxygenation..."
    }

# --- Submit ---
def submit(payload):
    r = requests.post(FORM_URL, data=payload, headers={"User-Agent": "Mozilla/5.0"})
    print("Submitted:", "OK" if r.status_code == 200 else f"HTTP {r.status_code}")

# --- Run multiple ---
if __name__ == "__main__":
    for i in range(3):  # number of responses
        data = build_payload()
        submit(data)
        time.sleep(1.5)

from Crypto.PublicKey import RSA
from Crypto.Cipher import PKCS1_OAEP
import base64
import sys
if len(sys.argv) < 3:
    print("Usage: python rsa_encrypt.py public_key.pem message")
    sys.exit()
public_key_file = sys.argv[1]
message = sys.argv[2]
with open(public_key_file, "rb") as file:
    public_key = RSA.import_key(file.read())
cipher = PKCS1_OAEP.new(public_key)
encrypted_data = cipher.encrypt(message.encode())
encrypted_base64 = base64.b64encode(encrypted_data).decode()
print(encrypted_base64)
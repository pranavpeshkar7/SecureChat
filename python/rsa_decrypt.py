from Crypto.PublicKey import RSA
from Crypto.Cipher import PKCS1_OAEP
import base64
import sys
if len(sys.argv) < 3:
    print("Usage: python rsa_decrypt.py private_key.pem encrypted_text")
    sys.exit()
private_key_file = sys.argv[1]
encrypted_text = sys.argv[2]
with open(private_key_file, "rb") as file:
    private_key = RSA.import_key(file.read())
encrypted_data = base64.b64decode(encrypted_text)
cipher = PKCS1_OAEP.new(private_key)
decrypted_data = cipher.decrypt(encrypted_data)
print(decrypted_data.decode())
from Crypto.Cipher import AES
from Crypto.Util.Padding import pad
import base64
import sys
if len(sys.argv) < 3:
    print("Usage: python aes_encrypt.py message secretkey")
    sys.exit()
message = sys.argv[1]
secret_key = sys.argv[2].encode()
cipher = AES.new(secret_key, AES.MODE_ECB)
encrypted_bytes = cipher.encrypt(pad(message.encode(), AES.block_size))
encrypted_text = base64.b64encode(encrypted_bytes).decode()
print(encrypted_text)
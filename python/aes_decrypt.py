from Crypto.Cipher import AES
from Crypto.Util.Padding import unpad
import base64
import sys
if len(sys.argv) < 3:
    print("Usage: python aes_decrypt.py encrypted_text secretkey")
    sys.exit()
encrypted_text = sys.argv[1]
secret_key = sys.argv[2].encode()
cipher = AES.new(secret_key, AES.MODE_ECB)
decoded_data = base64.b64decode(encrypted_text)
decrypted_bytes = unpad(cipher.decrypt(decoded_data), AES.block_size)
print(decrypted_bytes.decode())
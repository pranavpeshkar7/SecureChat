from Crypto.PublicKey import RSA
import sys
def generate_rsa_keys():
    key = RSA.generate(2048)
    private_key = key.export_key().decode()
    public_key = key.publickey().export_key().decode()
    return public_key, private_key
if __name__ == "__main__":
    public_key, private_key = generate_rsa_keys()
    print("-----PUBLIC KEY-----")
    print(public_key)
    print("-----PRIVATE KEY-----")
    print(private_key)
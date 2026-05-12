import os
import ftplib

def upload_directory(ftp, local_path, remote_path):
    print(f"Uploading {local_path} to {remote_path}...")
    
    # Try to create the remote directory
    try:
        ftp.mkd(remote_path)
    except Exception:
        pass # Directory might already exist

    for item in os.listdir(local_path):
        local_item_path = os.path.join(local_path, item)
        remote_item_path = remote_path + "/" + item
        
        if os.path.isfile(local_item_path):
            with open(local_item_path, 'rb') as f:
                print(f"  Uploading file: {item}")
                ftp.storbinary(f'STOR {remote_item_path}', f)
        elif os.path.isdir(local_item_path):
            upload_directory(ftp, local_item_path, remote_item_path)

# Connection details
FTP_HOST = 'ftpupload.net'
FTP_USER = 'if0_41820550'
FTP_PASS = 'wyujWh1tsG5dR6'
LOCAL_DIR = r'c:\Users\smile\OneDrive\DBMS\FoodOrderingSystem'
REMOTE_BASE = 'htdocs'

try:
    print("Connecting to FTP...")
    ftp = ftplib.FTP(FTP_HOST)
    ftp.login(FTP_USER, FTP_PASS)
    print("Connected!")

    upload_directory(ftp, LOCAL_DIR, REMOTE_BASE)

    ftp.quit()
    print("\nDeployment Successful!")
except Exception as e:
    print(f"Deployment Failed: {e}")

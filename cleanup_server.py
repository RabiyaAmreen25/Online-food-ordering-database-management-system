import ftplib
ftp = ftplib.FTP('ftpupload.net')
ftp.login('if0_41820550', 'wyujWh1tsG5dR6')
ftp.delete('htdocs/import_db.php')
ftp.quit()
print("Cleanup Successful!")

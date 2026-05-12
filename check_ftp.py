import ftplib
ftp = ftplib.FTP('ftpupload.net')
ftp.login('if0_41820550', 'wyujWh1tsG5dR6')
print(ftp.nlst())
ftp.quit()

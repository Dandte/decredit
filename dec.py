import base64,sys,os;f=sys.argv[1];n=os.path.splitext(f)[0];open(n,"wb").write(base64.b64decode(open(f).read()));print(n)

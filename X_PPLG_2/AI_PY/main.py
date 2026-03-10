import google.generativeai as genai

#ambil model
model = genai.GenerativeModel("gemini-3-flash-preview")

#menggunakan API sendiri
genai.configure(api_key="AIzaSyAV-oh6Mq3d8cyKopoGNSmY58-6XPreQPo")

#pertanyaan
ask = ("Mau tanya apa?")

#mengeola isi dari pertanyaan
response = model.generate_content(ask)

# Ouput
print(response.text)

#paste GC
https://boostsrap.pypa.io/get-pip.py
import pickle
import sys

# Load model
with open('model_random_forest.pkl', 'rb') as f:
    model = pickle.load(f)

# Ambil input tahun & bulan dari argumen
tahun = int(sys.argv[1])
bulan = int(sys.argv[2])

# Prediksi
prediksi = model.predict([[tahun, bulan]])
print(prediksi[0])

import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestRegressor
import pickle
import mysql.connector

# Koneksi ke MySQL
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",  # sesuaikan
    database="app_penjualan"
)

# Ambil data
query = "SELECT YEAR(tanggal) AS tahun, MONTH(tanggal) AS bulan, jumlah FROM penjualan"
df = pd.read_sql(query, conn)
conn.close()

# Fitur dan target
X = df[['tahun', 'bulan']]
y = df['jumlah']

# Split data
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Model Random Forest
model = RandomForestRegressor(n_estimators=100, random_state=42)
model.fit(X_train, y_train)

# Simpan model
with open('model_random_forest.pkl', 'wb') as f:
    pickle.dump(model, f)

print("✅ Model Random Forest berhasil disimpan!  Untitled1:35 - train_random_forest.py:35")

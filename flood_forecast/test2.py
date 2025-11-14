import pandas as pd
from sklearn.preprocessing import LabelEncoder

# Load data
df = pd.read_csv("static/dataset/flood_dataset.csv", parse_dates=["timestamp"])

# ----------------------
# 1. Basic Feature Engineering
# ----------------------
df['storage_ratio'] = df['water_level'] / df['reservoir_capacity']
df['net_flow'] = df['inflow_rate'] - df['outflow_rate']

# ----------------------
# 2. Temporal Features
# ----------------------
df['hour'] = df['timestamp'].dt.hour
df['day'] = df['timestamp'].dt.day
df['month'] = df['timestamp'].dt.month
df['weekday'] = df['timestamp'].dt.weekday

# ----------------------
# 3. Encode Categorical Features
# ----------------------
le_location = LabelEncoder()
df['sensor_location_encoded'] = le_location.fit_transform(df['sensor_location'])

le_risk = LabelEncoder()
df['predicted_flood_risk_encoded'] = le_risk.fit_transform(df['predicted_flood_risk'])

# ----------------------
# 4. Optional: Drop Columns Not Useful for Modeling
# ----------------------
df = df.drop(columns=[
    'timestamp', 
    'sensor_location', 
    'predicted_flood_risk'
])

# ----------------------
# 5. Save Preprocessed Data
# ----------------------
df.to_csv("flood_data_features.csv", index=False)

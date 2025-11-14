import pandas as pd
import matplotlib.pyplot as plt

df = pd.read_csv("static/dataset/flood_dataset.csv", parse_dates=["timestamp"])

plt.figure(figsize=(12, 6))
plt.plot(df["timestamp"], df["model_confidence"], marker='o', linestyle='-')
plt.title("Model Confidence Over Time")
plt.xlabel("Timestamp")
plt.ylabel("Model Confidence")
plt.xticks(rotation=45)
plt.grid(True)
plt.tight_layout()
plt.show()

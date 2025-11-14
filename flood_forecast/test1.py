import pandas as pd
import matplotlib.pyplot as plt
import seaborn as sns

# Load the data
df = pd.read_csv('static/dataset/flood_dataset.csv', parse_dates=['timestamp'])

# Convert flood risk to ordered categorical for plotting
flood_risk_order = ['Low', 'Medium', 'High']
df['predicted_flood_risk'] = pd.Categorical(df['predicted_flood_risk'], categories=flood_risk_order, ordered=True)

# Set timestamp as index for time series plots
df.set_index('timestamp', inplace=True)

# ------------------ 1. Time Series Plot ------------------
'''plt.figure(figsize=(14, 6))
for col in ['water_level', 'inflow_rate', 'rainfall']:
    plt.plot(df.index, df[col], label=col)
plt.title('Water Level, Inflow Rate, and Rainfall Over Time')
plt.xlabel('Timestamp')
plt.ylabel('Value')
plt.legend()
plt.grid(True)
plt.tight_layout()
plt.savefig('static/graph/g1.png')
plt.show()

# ------------------ 2. Flood Risk vs Historical ------------------
risk_vs_actual = pd.crosstab(df['predicted_flood_risk'], df['historical_flood_flag'], normalize='index')
risk_vs_actual.plot(kind='bar', stacked=True, colormap='coolwarm')
plt.title('Predicted Flood Risk vs Historical Flood Flag')
plt.xlabel('Predicted Flood Risk')
plt.ylabel('Proportion of Historical Floods')
plt.xticks(rotation=0)
plt.legend(['No Flood', 'Flood'], title='Historical Flag')
plt.tight_layout()
plt.savefig('static/graph/g4.png')
plt.show()

# ------------------ 3. Correlation Heatmap ------------------
# Only use numerical columns
numeric_cols = df.select_dtypes(include='number')
plt.figure(figsize=(12, 8))
sns.heatmap(numeric_cols.corr(), annot=True, cmap='coolwarm', fmt=".2f")
plt.title('Feature Correlation Heatmap')
plt.tight_layout()
plt.savefig('static/graph/g2.png')
plt.show()'''

# ------------------ 4. Flood Risk Count Plot ------------------
sns.countplot(data=df, x='predicted_flood_risk', order=flood_risk_order, palette='Set2')
plt.title('Flood Risk Prediction Distribution')
plt.xlabel('Flood Risk')
plt.ylabel('Count')
plt.tight_layout()
plt.savefig('static/graph/g3.png')
plt.show()

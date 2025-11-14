# main.py
import os
import base64
import io
import math
from flask import Flask, render_template, Response, redirect, request, session, abort, url_for
import mysql.connector
import hashlib
import datetime
import calendar
import random
from random import randint
from urllib.request import urlopen
import webbrowser
from plotly import graph_objects as go
from datetime import datetime
import matplotlib.pyplot as plt
import pandas as pd
import numpy as np
import plotly.express as px

import csv
import matplotlib.dates as mdates
import seaborn as sns
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix
import warnings
warnings.filterwarnings('ignore')

mydb = mysql.connector.connect(
  host="localhost",
  user="root",
  password="",
  charset="utf8",
  database="flood_alert"

)

app = Flask(__name__)
##session key
app.secret_key = 'abcdef'
#######
UPLOAD_FOLDER = 'static/upload'
ALLOWED_EXTENSIONS = { 'csv'}
app.config['UPLOAD_FOLDER'] = UPLOAD_FOLDER
#####
@app.route('/', methods=['GET', 'POST'])
def admin():
    msg=""

    return render_template('admin.html',msg=msg)

@app.route('/load_data', methods=['GET', 'POST'])
def load_data():
    msg=""
    cnt=0
    filename = 'static/dataset/dataset.csv'
    data1 = pd.read_csv(filename, header=0)
    data2 = list(data1.values.flatten())
    data=[]
    i=0
    sd=len(data1)
    rows=len(data1.values)
    
    #print(str(sd)+" "+str(rows))
    for ss in data1.values:
        cnt=len(ss)
        if i<200:        
            data.append(ss)
        i+=1
    cols=cnt
    #if request.method=='POST':
    #    return redirect(url_for('preprocess'))
    return render_template('load_data.html',data=data, msg=msg, rows=rows, cols=cols)

@app.route('/preprocess', methods=['GET', 'POST'])
def preprocess():
    msg=""
    mem=0
    cnt=0
    cols=0
    filename = 'static/dataset/dataset.csv'
    data1 = pd.read_csv(filename, header=0)
    data2 = list(data1.values.flatten())
    cname=[]
    data=[]
    dtype=[]
    dtt=[]
    nv=[]
    i=0
    
    sd=len(data1)
    rows=len(data1.values)
    
    #print(data1.columns)
    col=data1.columns
    #print(data1[0])
    for ss in data1.values:
        cnt=len(ss)
        

    i=0
    while i<cnt:
        j=0
        x=0
        for rr in data1.values:
            dt=type(rr[i])
            if rr[i]!="":
                x+=1
            
            j+=1
        dtt.append(dt)
        nv.append(str(x))
        
        i+=1

    arr1=np.array(col)
    arr2=np.array(nv)
    data3=np.vstack((arr1, arr2))


    arr3=np.array(data3)
    arr4=np.array(dtt)
    
    data=np.vstack((arr3, arr4))
   
    print(data)
    cols=cnt
    mem=float(rows)*0.75

    #if request.method=='POST':
    #    return redirect(url_for('feature_ext'))
    
    return render_template('preprocess.html',data=data, msg=msg, rows=rows, cols=cols, dtype=dtype, mem=mem)

@app.route('/feature', methods=['GET', 'POST'])
def feature():
    # Load the data
    df = pd.read_csv('static/dataset/flood_dataset.csv', parse_dates=['timestamp'])

    # Convert flood risk to ordered categorical for plotting
    flood_risk_order = ['Low', 'Medium', 'High']
    df['predicted_flood_risk'] = pd.Categorical(df['predicted_flood_risk'], categories=flood_risk_order, ordered=True)

    # Set timestamp as index for time series plots
    df.set_index('timestamp', inplace=True)

    #Time Series Plot ------------------
    plt.figure(figsize=(14, 6))
    for col in ['water_level', 'inflow_rate', 'rainfall']:
        plt.plot(df.index, df[col], label=col)
    plt.title('Water Level, Inflow Rate, and Rainfall Over Time')
    plt.xlabel('Timestamp')
    plt.ylabel('Value')
    plt.legend()
    plt.grid(True)
    plt.tight_layout()
    #plt.savefig('static/graph/g1.png')
    #plt.show()

    #Flood Risk vs Historical ------------------
    risk_vs_actual = pd.crosstab(df['predicted_flood_risk'], df['historical_flood_flag'], normalize='index')
    risk_vs_actual.plot(kind='bar', stacked=True, colormap='coolwarm')
    plt.title('Predicted Flood Risk vs Historical Flood Flag')
    plt.xlabel('Predicted Flood Risk')
    plt.ylabel('Proportion of Historical Floods')
    plt.xticks(rotation=0)
    plt.legend(['No Flood', 'Flood'], title='Historical Flag')
    plt.tight_layout()
    #plt.savefig('static/graph/g4.png')
    #plt.show()

    #Correlation Heatmap ------------------
    # Only use numerical columns
    numeric_cols = df.select_dtypes(include='number')
    plt.figure(figsize=(12, 8))
    sns.heatmap(numeric_cols.corr(), annot=True, cmap='coolwarm', fmt=".2f")
    plt.title('Feature Correlation Heatmap')
    plt.tight_layout()
    #plt.savefig('static/graph/g2.png')
    #plt.show()

    #Flood Risk Count Plot ------------------
    sns.countplot(data=df, x='predicted_flood_risk', order=flood_risk_order, palette='Set2')
    plt.title('Flood Risk Prediction Distribution')
    plt.xlabel('Flood Risk')
    plt.ylabel('Count')
    plt.tight_layout()
    #plt.savefig('static/graph/g3.png')
    #plt.show()

    return render_template('feature.html')
    

@app.route('/classify', methods=['GET', 'POST'])
def classify():
    msg=""
    cnt=0
    filename = 'static/dataset/flood_dataset.csv'
    data1 = pd.read_csv(filename, header=0)
    data2 = list(data1.values.flatten())
    data=[]
    i=0
    sd=len(data1)
    rows=len(data1.values)
    
    #print(str(sd)+" "+str(rows))
    for ss in data1.values:
        cnt=len(ss)
        if i<200:        
            data.append(ss)
        i+=1
    cols=cnt

    return render_template('classify.html',data=data)

##LSTM
def load_data(stock, seq_len):
    amount_of_features = len(stock.columns)
    data = stock.as_matrix() #pd.DataFrame(stock)
    sequence_length = seq_len + 1
    result = []
    for index in range(len(data) - sequence_length):
        result.append(data[index: index + sequence_length])

    result = np.array(result)
    row = round(0.9 * result.shape[0])
    train = result[:int(row), :]
    x_train = train[:, :-1]
    y_train = train[:, -1][:,-1]
    x_test = result[int(row):, :-1]
    y_test = result[int(row):, -1][:,-1]

    x_train = np.reshape(x_train, (x_train.shape[0], x_train.shape[1], amount_of_features))
    x_test = np.reshape(x_test, (x_test.shape[0], x_test.shape[1], amount_of_features))  

    return [x_train, y_train, x_test, y_test]

def train(train_iter, dev_iter, test_iter, model, args):
    if args.cuda:
        model.cuda()

    if args.Adam is True:
        print("Adam Training......")
        optimizer = torch.optim.Adam(model.parameters(), lr=args.lr, weight_decay=args.init_weight_decay)
    elif args.SGD is True:
        print("SGD Training.......")
        optimizer = torch.optim.SGD(model.parameters(), lr=args.lr, weight_decay=args.init_weight_decay,
                                    momentum=args.momentum_value)
    elif args.Adadelta is True:
        print("Adadelta Training.......")
        optimizer = torch.optim.Adadelta(model.parameters(), lr=args.lr, weight_decay=args.init_weight_decay)

    steps = 0
    model_count = 0
    best_accuracy = Best_Result()
    model.train()
    for epoch in range(1, args.epochs+1):
        steps = 0
        print("\n## The {} Epoch, All {} Epochs ! ##".format(epoch, args.epochs))
        for batch in train_iter:
            feature, target = batch.text, batch.label.data.sub_(1)
            if args.cuda is True:
                feature, target = feature.cuda(), target.cuda()

            target = autograd.Variable(target)  # question 1
            optimizer.zero_grad()
            logit = model(feature)
            loss = F.cross_entropy(logit, target)
            loss.backward()
            if args.init_clip_max_norm is not None:
                utils.clip_grad_norm_(model.parameters(), max_norm=args.init_clip_max_norm)
            optimizer.step()

            steps += 1
            if steps % args.log_interval == 0:
                train_size = len(train_iter.dataset)
                corrects = (torch.max(logit, 1)[1].view(target.size()).data == target.data).sum()
                accuracy = float(corrects)/batch.batch_size * 100.0
                sys.stdout.write(
                    '\rBatch[{}/{}] - loss: {:.6f}  acc: {:.4f}%({}/{})'.format(steps,
                                                                            train_size,
                                                                             loss.item(),
                                                                             accuracy,
                                                                             corrects,
                                                                             batch.batch_size))
            if steps % args.test_interval == 0:
                print("\nDev  Accuracy: ", end="")
                eval(dev_iter, model, args, best_accuracy, epoch, test=False)
                print("Test Accuracy: ", end="")
                eval(test_iter, model, args, best_accuracy, epoch, test=True)
            if steps % args.save_interval == 0:
                if not os.path.isdir(args.save_dir): os.makedirs(args.save_dir)
                save_prefix = os.path.join(args.save_dir, 'snapshot')
                save_path = '{}_steps{}.pt'.format(save_prefix, steps)
                torch.save(model.state_dict(), save_path)
                if os.path.isfile(save_path) and args.rm_model is True:
                    os.remove(save_path)
                model_count += 1
    return model_count


def eval(data_iter, model, args, best_accuracy, epoch, test=False):
    model.eval()
    corrects, avg_loss = 0, 0
    for batch in data_iter:
        feature, target = batch.text, batch.label
        target.data.sub_(1)
        if args.cuda is True:
            feature, target = feature.cuda(), target.cuda()
        logit = model(feature)
        loss = F.cross_entropy(logit, target)

        avg_loss += loss.item()
        corrects += (torch.max(logit, 1)[1].view(target.size()).data == target.data).sum()

    size = len(data_iter.dataset)
    avg_loss = loss.item()/size
    accuracy = float(corrects)/size * 100.0
    model.train()
    print(' Evaluation - loss: {:.6f}  acc: {:.4f}%({}/{}) '.format(avg_loss, accuracy, corrects, size))
    if test is False:
        if accuracy >= best_accuracy.best_dev_accuracy:
            best_accuracy.best_dev_accuracy = accuracy
            best_accuracy.best_epoch = epoch
            best_accuracy.best_test = True
    if test is True and best_accuracy.best_test is True:
        best_accuracy.accuracy = accuracy

    if test is True:
        print("The Current Best Dev Accuracy: {:.4f}, and Test Accuracy is :{:.4f}, locate on {} epoch.\n".format(
            best_accuracy.best_dev_accuracy, best_accuracy.accuracy, best_accuracy.best_epoch))
    if test is True:
        best_accuracy.best_test = False
        
def build_model(layers):
    model = Sequential()

    model.add(LSTM(
        input_dim=layers[0],
        output_dim=layers[1],
        return_sequences=True))
    model.add(Dropout(0.2))

    model.add(LSTM(
        layers[2],
        return_sequences=False))
    model.add(Dropout(0.2))

    model.add(Dense(
        output_dim=layers[2]))
    model.add(Activation("linear"))

    start = time.time()
    model.compile(loss="mse", optimizer="rmsprop",metrics=['accuracy'])
    print("Compilation Time : ", time.time() - start)
    return model

def build_model2(layers):
        d = 0.2
        model = Sequential()
        model.add(LSTM(128, input_shape=(layers[1], layers[0]), return_sequences=True))
        model.add(Dropout(d))
        model.add(LSTM(64, input_shape=(layers[1], layers[0]), return_sequences=False))
        model.add(Dropout(d))
        model.add(Dense(16,init='uniform',activation='relu'))        
        model.add(Dense(1,init='uniform',activation='linear'))
        model.compile(loss='mse',optimizer='adam',metrics=['accuracy'])
        return model

def predict_flood_risk(input_data):
    risk_score = 0

    if float(input_data["water_level"]) > 75:
        risk_score += 2
    if float(input_data["inflow_rate"]) > float(input_data["outflow_rate"]):
        risk_score += 2
    if float(input_data["rainfall"]) > 100:
        risk_score += 2
    if float(input_data["humidity"]) > 80:
        risk_score += 1
    if float(input_data["pressure"]) < 985:
        risk_score += 1
    if float(input_data["water_level"]) > float(input_data["alert_threshold"]):
        risk_score += 2
    print(risk_score)
    if risk_score >= 7:
        return "High", 0.9
    elif risk_score >= 4:
        return "Medium", 0.7
    else:
        return "Low", 0.6

@app.route('/test')
def form():
    sid=request.args.get("sid")
    ff=open("static/user.txt","r")
    uname=ff.read()
    ff.close()
    
    mycursor = mydb.cursor()
    mycursor.execute("SELECT * FROM dam_user where uname=%s",(uname,))
    dd = mycursor.fetchone()

    mycursor.execute("SELECT * FROM dam_details where id=%s",(sid,))
    dd2 = mycursor.fetchone()
    dam=dd2[1]
    
    return render_template('result.html',sid=sid,dam=dam)

@app.route('/predict', methods=['POST'])
def predict():
    mess=""
    name=""
    name2=""
    name3=""
    mobile=""
    mobile2=""
    mobile3=""
    sid=request.args.get("sid")
    data = request.form.to_dict()
    risk, confidence = predict_flood_risk(data)

    ff=open("static/user.txt","r")
    uname=ff.read()
    ff.close()

    mycursor = mydb.cursor()
    mycursor.execute("SELECT * FROM dam_user where uname=%s",(uname,))
    dd = mycursor.fetchone()

    mycursor.execute("SELECT * FROM dam_details where id=%s",(sid,))
    dd2 = mycursor.fetchone()
    dam=dd2[1]
    name=dd2[10]
    mobile=str(dd2[11])

    name2=dd2[12]
    mobile2=str(dd2[13])

    name3=dd2[14]
    mobile3=str(dd2[15])

    if risk=="High":
        mess=""+dam+" is currently overfull, Immediate action is advised";

    elif risk=="Medium":
        mess="Medium Flood Risk, prepare for possible flooding"
    
    return render_template('result.html', risk=risk, confidence=confidence,sid=sid,dam=dam,name=name,mobile=mobile,name2=name2,name3=name3,mobile2=mobile2,mobile3=mobile3,mess=mess)
##########################
@app.route('/logout')
def logout():
    # remove the username from the session if it is there
    session.pop('username', None)
    return redirect(url_for('index'))



if __name__ == '__main__':
    app.run(host='0.0.0.0', debug=True)




* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #eef2f7;
    padding: 30px 15px;
}

.container {
    max-width: 650px;
    margin: auto;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.header {
    background: #17365d;
    color: white;
    text-align: center;
    padding: 30px 15px;
}

.header h1 {
    font-size: 25px;
    margin-bottom: 10px;
}

.header p {
    color: #dce6f1;
    margin-top: 7px;
    font-size: 14px;
}

form {
    padding: 30px;
}

h2 {
    color: #17365d;
    font-size: 19px;
    margin: 20px 0;
    border-bottom: 2px solid #dce6f1;
    padding-bottom: 10px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: bold;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    background: #fff;
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: #17365d;
    box-shadow: 0 0 4px rgba(23,54,93,0.2);
}

textarea {
    height: 90px;
    resize: vertical;
}

.buttons {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

button {
    flex: 1;
    padding: 13px;
    background: #17365d;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
}

button:hover {
    background: #24558b;
}

.reset {
    background: #64748b;
}

.reset:hover {
    background: #475569;
}

#message {
    color: #dc2626;
    margin-top: 10px;
    font-size: 14px;
}

.footer {
    text-align: center;
    padding: 18px;
    background: #f8fafc;
    color: #64748b;
    font-size: 13px;
    line-height: 1.8;
}

@media (max-width: 500px) {
    form {
        padding: 20px;
    }

    .header h1 {
        font-size: 21px;
    }

    .buttons {
        flex-direction: column;
    }
}

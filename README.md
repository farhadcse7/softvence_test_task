# Softvence Test Task
---

## 📝 Project Name
**Softvence Test Task**

---

## ⚙️ Requirements
- PHP >= **8.2.12**
- Composer
- Laravel >= **12**
- MySQL  

---

## 🚀 Installation Steps

### 1️⃣ Clone the repository

```bash
git clone https://github.com/farhadcse7/softvence_test_task
```

_or download from Google Drive:_  
[📥 Google Drive Link](https://drive.google.com/drive/folders/1REAJChE15oblfpZYFPCgEnTrh886A3rL?usp=sharing)

---

### 2️⃣ Navigate to the project directory

```bash
cd softvence_test_task
```

---

### 3️⃣ Configure the `.env` file

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=softvence_test_task
DB_USERNAME=root
DB_PASSWORD=
```

> ⚠️ **Note:** Update database credentials according to your local setup.

---

### 4️⃣ Install PHP dependencies

```bash
composer install
```

---

### 5️⃣ Generate the application key

```bash
php artisan key:generate
```

---

### 6️⃣ Import the database

Import the SQL file located in the `db` folder:  
`softvence_test_task.sql`  

---

### 7️⃣ Install frontend dependencies & build assets (if need)

```bash
npm install
npm run dev   # For development
npm run build # For production
```

---

### 8️⃣ Start the development server

```bash
php artisan serve
```

---

### 9️⃣ Access the application

Open your browser and visit:  
[🌐 http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 🔑 Login Access

- **Email:** `admin@gmail.com`  
- **Password:** `12345678`

---

## 💡 Tips & Notes
- Make sure PHP, Composer, and Node.js are installed and up-to-date.


# 🔐 Security Configuration Guide

## ⚠️ IMPORTANT: Protecting Your Credentials

This application now uses **environment variables** to store sensitive credentials securely. Follow these steps before deployment:

---

## 📋 Setup Instructions

### 1. **Create Your Environment File**
```bash
cp .env.example .env
```

### 2. **Configure Your Credentials**
Edit the `.env` file and replace the placeholder values with your actual credentials:

```env
# Database Configuration
DB_HOST=localhost
DB_USERNAME=root
DB_PASSWORD=your_actual_database_password
DB_NAME=parking

# SMTP Configuration
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USERNAME=your_email@gmail.com
SMTP_PASSWORD=your_gmail_app_password
SMTP_FROM_EMAIL=your_email@gmail.com
SMTP_FROM_NAME=Car Parking System
```

### 3. **Generate Gmail App Password**
For Gmail SMTP, you **MUST** use an App Password (not your regular Gmail password):

1. Go to [Google Account Settings](https://myaccount.google.com/)
2. Navigate to **Security** → **2-Step Verification** (enable if not already)
3. Go to **App Passwords**: https://myaccount.google.com/apppasswords
4. Select **Mail** and **Other (Custom name)**
5. Name it "Car Parking System"
6. Copy the 16-character password
7. Paste it in `.env` as `SMTP_PASSWORD`

---

## 🚫 What NOT to Do

### ❌ NEVER commit `.env` to Git
The `.env` file contains sensitive credentials and should **NEVER** be committed to version control.

✅ **Safe to commit**: `.env.example` (template with no real credentials)  
❌ **NEVER commit**: `.env` (contains actual credentials)

### ❌ NEVER hardcode credentials in PHP files
All credentials should be loaded from environment variables using the `env()` function.

**Bad:**
```php
$mail->Username = 'myemail@gmail.com';  // ❌ Hardcoded
$mail->Password = 'mypassword123';      // ❌ Hardcoded
```

**Good:**
```php
$mail->Username = env('SMTP_USERNAME');  // ✅ From .env
$mail->Password = env('SMTP_PASSWORD');  // ✅ From .env
```

---

## 🔒 Security Checklist Before Deployment

- [ ] `.env` file is created and configured with actual credentials
- [ ] `.env` is listed in `.gitignore`
- [ ] `.env.example` is committed (with placeholder values only)
- [ ] Gmail App Password is generated and used (not regular password)
- [ ] Database credentials are correct in `.env`
- [ ] File permissions are set correctly (`.env` should be readable only by web server)
- [ ] No hardcoded credentials remain in any PHP files

---

## 📁 File Structure

```
cpTesting2_/
├── .env                 # ❌ NEVER commit (actual credentials)
├── .env.example         # ✅ Safe to commit (template)
├── .gitignore           # ✅ Ensures .env is not committed
├── env.php              # Environment loader
├── config.php           # Database config (uses env variables)
├── booklot.php          # SMTP config (uses env variables)
└── ...
```

---

## 🛡️ Additional Security Recommendations

### 1. **Set Proper File Permissions**
```bash
chmod 600 .env          # Only owner can read/write
chmod 644 .env.example  # Everyone can read, only owner can write
```

### 2. **Use HTTPS in Production**
Always use SSL/TLS certificates in production to encrypt data in transit.

### 3. **Keep Dependencies Updated**
Regularly update PHPMailer and other dependencies to patch security vulnerabilities.

### 4. **Enable Error Logging**
In production, set `APP_DEBUG=false` in `.env` and log errors to files instead of displaying them.

### 5. **Use Prepared Statements**
Always use prepared statements for database queries (already implemented in this project).

---

## 🚀 Deployment Steps

### For Production Server:

1. **Upload all files EXCEPT `.env`**
2. **Create `.env` directly on the server** with production credentials
3. **Set file permissions**: `chmod 600 .env`
4. **Test email functionality** to ensure SMTP works
5. **Set `APP_ENV=production`** and `APP_DEBUG=false` in `.env`

### For Version Control (Git):

```bash
# Verify .env is ignored
git status

# You should NOT see .env in the list
# You SHOULD see .env.example

# Commit changes
git add .
git commit -m "Secure credentials using environment variables"
git push
```

---

## 🆘 Troubleshooting

### "ERROR: .env file not found"
**Solution**: Copy `.env.example` to `.env` and configure your credentials.

### "SMTP Authentication Failed"
**Solution**: 
- Ensure you're using a Gmail App Password (not regular password)
- Check that 2-Step Verification is enabled on your Google account
- Verify `SMTP_USERNAME` and `SMTP_PASSWORD` in `.env`

### "Database Connection Failed"
**Solution**: 
- Verify `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, and `DB_NAME` in `.env`
- Ensure MySQL/MariaDB is running
- Check database exists and user has proper permissions

---

## 📞 Support

If you encounter issues, check:
1. `.env` file exists and has correct values
2. File permissions are set correctly
3. All required PHP extensions are installed (mysqli, openssl)
4. Gmail App Password is generated and used

---

**Remember**: Security is not a one-time setup. Regularly review and update your security practices! 🔐

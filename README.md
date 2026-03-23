# Portfolio Website with Backend

A modern, responsive portfolio website for Raj Babu Goswami, a B.Tech Computer Science student, featuring a complete backend for contact form submissions.

## 🚀 Features

- **Modern Design**: Dark theme with golden accents and smooth animations
- **Responsive Layout**: Works perfectly on all devices
- **Interactive Elements**: Typing animation, project modals, hover effects
- **Contact Form**: Functional backend with email notifications
- **Skills Showcase**: Visual representation of technical skills
- **Project Gallery**: Interactive project cards with modal details
- **Certifications**: Display of academic and professional certifications

## 🛠️ Tech Stack

### Frontend
- HTML5
- CSS3 (Grid, Flexbox, Animations)
- JavaScript (ES6+)
- Boxicons for icons
- Google Fonts (Inter)

### Backend
- PHP 8.x
- MySQL database
- PDO for secure DB connection

## 📋 Prerequisites

- PHP 8.x installed and configured
- MySQL server installed and running
- Web server (Apache/Nginx/XAMPP/WAMP/LAMP/MAMP)

## 🔧 Installation & Setup

1. **Clone or download the project files**.
2. Copy folder to your web server root (e.g., `htdocs` in XAMPP).
3. Create `.env` from `.env.example` and fill database details:
   ```ini
   DB_HOST=localhost
   DB_NAME=portfolio
   DB_USER=root
   DB_PASS=
   NOTIFY_EMAIL=youremail@example.com
   ```
4. Create MySQL database and table:
   ```sql
   CREATE DATABASE portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE portfolio;
   CREATE TABLE contacts (
     id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
     name VARCHAR(255) NOT NULL,
     email VARCHAR(255) NOT NULL,
     subject VARCHAR(255) NOT NULL,
     message TEXT NOT NULL,
     created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
   );
   ```
5. Ensure `db_config.php` and `contact.php` are in project root.
6. Start web server (XAMPP/WAMP/MAMP) and open:
   `http://localhost/your-folder`.
7. Submit the contact form; data is saved in MySQL and optional notification is sent.

## 📁 Project Structure

```
portfolio-project/
├── index.html          # Main HTML file
├── style.css           # Stylesheet
├── script.js           # Frontend JavaScript
├── contact.php         # PHP contact backend
├── db_config.php       # MySQL connection and config loader
├── .env.example        # Environment template
├── .env                # Environment values (not committed)
└── README.md           # This file
```

## 📁 Project Structure

```
portfolio-project/
├── index.html          # Main HTML file
├── style.css           # Stylesheet
├── script.js           # Frontend JavaScript
├── contact.php         # PHP contact backend
├── .env.example        # (optional) environment template
├── .env                # (optional) environment file
└── README.md           # This file
```

## 🔧 Configuration

### Email Settings
The backend uses Gmail SMTP for sending emails. Make sure to:
- Use a Gmail account
- Enable 2-Factor Authentication
- Generate an App Password (not your regular password)
- Update `.env` with correct credentials

### Port Configuration
By default, the server runs on port 3000. You can change this in `.env`:
```env
PORT=8080
```

## 📧 Email Functionality

The contact form sends emails to both:
1. **You** (recipient email) - to receive contact form submissions
2. **Sender** (auto-reply) - to confirm their message was received

Email templates include:
- Professional HTML formatting
- Sender's message details
- Your contact information
- Responsive design

## 🎨 Customization

### Frontend Changes
- Edit `index.html` for content updates
- Modify `style.css` for styling changes
- Update `script.js` for functionality changes

### Backend Changes
- Edit `server.js` for API modifications
- Update email templates in the contact route
- Add new endpoints as needed

### Content Updates
- Update personal information in `index.html`
- Replace placeholder project details
- Add real certification images
- Update social media links

## 🚀 Deployment

### Local Development
```bash
npm run dev  # With nodemon for auto-restart
```

### Production Deployment
1. Set up a production server (Heroku, DigitalOcean, AWS, etc.)
2. Configure environment variables
3. Use a process manager like PM2
4. Set up a reverse proxy (nginx) if needed

### Environment Variables for Production
```env
NODE_ENV=production
EMAIL_USER=your-gmail@gmail.com
EMAIL_PASS=your-app-password
RECIPIENT_EMAIL=your-email@gmail.com
PORT=3000
```

## 🔒 Security Notes

- Never commit `.env` file to version control
- Use strong, unique app passwords for Gmail
- Consider using services like SendGrid for production email
- Implement rate limiting for contact form submissions
- Add input validation and sanitization

## 🐛 Troubleshooting

### Common Issues

1. **Email not sending:**
   - Check Gmail credentials in `.env`
   - Verify 2FA is enabled and App Password is correct
   - Check Gmail security settings

2. **Server not starting:**
   - Ensure port 3000 is available
   - Check for syntax errors in `server.js`
   - Verify all dependencies are installed

3. **Form submission errors:**
   - Check browser console for JavaScript errors
   - Verify all required fields are filled
   - Check network connectivity

### Debug Mode
Add this to your `.env` for detailed logging:
```env
DEBUG=true
```

## 📈 Future Enhancements

- [ ] Add database for storing contact messages
- [ ] Implement admin panel for managing content
- [ ] Add blog/newsletter functionality
- [ ] Integrate with GitHub API for project data
- [ ] Add analytics tracking
- [ ] Implement caching for better performance
- [ ] Add file upload functionality for projects

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 👨‍💻 Author

**Raj Babu Goswami**
- B.Tech Computer Science Student
- Web Developer & Programmer
- Email: rajbabugoswami43@gmail.com
- Phone: +91 9565944278

---

*Built with ❤️ using HTML, CSS, JavaScript, and Node.js*
// 语言切换功能
let currentLang = 'zh'; // 默认中文

document.getElementById('langToggle').addEventListener('click', function() {
    currentLang = currentLang === 'zh' ? 'en' : 'zh';
    this.textContent = currentLang === 'zh' ? 'EN' : '中';
    updateLanguage();
});

function updateLanguage() {
    // 更新所有文本内容
    document.querySelectorAll('[data-en][data-zh]').forEach(element => {
        element.textContent = element.getAttribute(`data-${currentLang}`);
    });
    
    // 更新表单占位符
    document.querySelectorAll('[data-en-placeholder]').forEach(input => {
        input.placeholder = currentLang === 'en' ? 
            input.getAttribute('data-en-placeholder') : 
            input.getAttribute('placeholder');
    });
    
    // 更新按钮文本
    document.querySelectorAll('button[data-en][data-zh]').forEach(btn => {
        btn.textContent = btn.getAttribute(`data-${currentLang}`);
    });
}

// 移动端菜单切换
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');

hamburger.addEventListener('click', function() {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// 关闭菜单当点击菜单项时
document.querySelectorAll('.nav-menu a').forEach(link => {
    link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
    });
});

// 平滑滚动
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// 表单提交
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // 发送数据到后端
    fetch('backend.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert(currentLang === 'zh' ? '消息发送成功！' : 'Message sent successfully!');
            this.reset();
        } else {
            alert(currentLang === 'zh' ? '发送失败，请重试。' : 'Failed to send, please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert(currentLang === 'zh' ? '发送失败，请重试。' : 'Failed to send, please try again.');
    });
});

// 页面滚动时的导航栏效果
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
    }
});

// 页面加载时的动画效果
document.addEventListener('DOMContentLoaded', function() {
    // 可以添加更多初始化代码
});
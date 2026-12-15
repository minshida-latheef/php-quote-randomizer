const copyBtn = document.getElementById('copy-btn');
const themeBtn = document.getElementById('theme-btn');
const statusMsg = document.getElementById('status-msg');

// Copy quote to clipboard
copyBtn.addEventListener('click', () => {
    const quote = document.getElementById('quote-text').innerText;
    const author = document.getElementById('quote-author').innerText;
    
    navigator.clipboard.writeText(`${quote} ${author}`).then(() => {
        statusMsg.innerText = 'Copied to clipboard!';
        setTimeout(() => { statusMsg.innerText = ''; }, 2000);
    });
});

// Change accent color without reloading the page
themeBtn.addEventListener('click', () => {
    const colors = ['#4F46E5', '#059669', '#D97706', '#DC2626', '#7C3AED', '#0284C7', '#DB2777'];
    const randomColor = colors[Math.floor(Math.random() * colors.length)];
    document.body.style.setProperty('--accent', randomColor);
});

const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2000);
}

function copyText(txt) {
    navigator.clipboard.writeText(txt);
    showToast('Copied to clipboard!');
}

function genPwd() {
    const len = parseInt(document.getElementById('len-r').value);
    document.getElementById('len-val').textContent = len;
    let chars = '';
    if(document.getElementById('t-up').checked) chars += 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    if(document.getElementById('t-low').checked) chars += 'abcdefghijklmnopqrstuvwxyz';
    if(document.getElementById('t-num').checked) chars += '0123456789';
    if(document.getElementById('t-sym').checked) chars += '!@#$%^&*()_+-=[]{}|;:,.<>?';
    if(!chars) chars = 'abcdefghijklmnopqrstuvwxyz';
    
    let pwd = '';
    for(let i=0; i<len; i++) pwd += chars.charAt(Math.floor(Math.random() * chars.length));
    
    document.getElementById('gen-out').value = pwd;
    document.getElementById('save-pwd').value = pwd;
    
    const bar = document.getElementById('str-bar');
    if(len < 12) { bar.style.width = '33%'; bar.style.background = '#ef4444'; }
    else if(len < 20) { bar.style.width = '66%'; bar.style.background = '#fbbf24'; }
    else { bar.style.width = '100%'; bar.style.background = '#10b981'; }
}

function copyPwd() { copyText(document.getElementById('gen-out').value); }

document.getElementById('save-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    fetch('?page=dashboard', { method: 'POST', body: fd })
        .then(r=>r.json())
        .then(res => {
            if(res.status === 'success') {
                showToast('Password Saved!');
                setTimeout(()=>location.reload(), 1000);
            }
        });
});

function delPwd(id) {
    if(!confirm('Delete this password?')) return;
    const fd = new FormData();
    fd.append('action', 'delete_pwd');
    fd.append('id', id);
    fd.append('csrf_token', csrf);
    fetch('?page=dashboard', { method: 'POST', body: fd })
        .then(()=>location.reload());
}

if(document.getElementById('gen-out')) genPwd();
document.getElementById('len-r')?.addEventListener('input', genPwd);
document.querySelectorAll('.toggles input')?.forEach(c => c.addEventListener('change', genPwd));                          
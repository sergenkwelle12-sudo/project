document.querySelectorAll('form.ajax').forEach(form => {
    form.addEventListener('submit', async e => {
        e.preventDefault(); 
        try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form) }); 
        const text = await res.text(); 
        let data; 
        try { 
            data = JSON.parse(text);  
        } catch{
            alert('Server error:\n' + text.substring(0, 300)); 
            return; 
        }  
        if (data.error) alert(data.error); 
        else location.reload();  
    } catch (err) {
        alert('Request failed: ' + err.message); 
    }
    });
}); 
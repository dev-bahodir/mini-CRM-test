<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ariza yuborish</title>

    <style>
        body { font-family: Arial; padding: 20px; }
        .form-group { margin-bottom: 12px; }
        .message { margin-top: 15px; font-size: 15px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

<h2>Feedback Form</h2>

<form id="ticketForm" enctype="multipart/form-data">
    <div class="form-group">
        <label>Mijoz ismi</label>
        <input type="text" name="customer[name]" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="customer[email]">
    </div>

    <div class="form-group">
        <label>Telefon</label>
        <input type="text" name="customer[phone]">
    </div>

    <div class="form-group">
        <label>Mavzu</label>
        <input type="text" name="subject" required>
    </div>

    <div class="form-group">
        <label>Matn</label>
        <textarea name="body" required></textarea>
    </div>

    <div class="form-group">
        <label>Fayllar</label>
        <input type="file" name="files[]" multiple>
    </div>

    <button type="submit">Yuborish</button>
</form>

<div id="msg" class="message"></div>

<script>
    document.getElementById('ticketForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const msg = document.getElementById('msg');
        msg.innerHTML = '';
        msg.className = 'message';

        const formData = new FormData(this);

        try {
            const res = await fetch('/api/tickets', {
                method: 'POST',
                headers: {
                    'X-USER-ID': 1, // test uchun (admin)
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await res.json();

            if (res.status === 201) {
                msg.innerHTML = data.message;
                msg.classList.add('success');
                this.reset();
            } else {
                msg.innerHTML = data.message ?? 'Xatolik yuz berdi';
                msg.classList.add('error');
            }

        } catch (err) {
            msg.innerHTML = 'Tarmoq xatoligi';
            msg.classList.add('error');
        }
    });
</script>

</body>
</html>

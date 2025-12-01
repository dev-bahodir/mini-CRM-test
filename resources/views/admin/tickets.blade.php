<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Admin – Ticketlar</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th { background: #f0f0f0; }
        .btn {
            padding: 6px 12px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            cursor: pointer;
            border: none;
        }
        .btn:disabled {
            background: #aaa;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<h2>Ticketlar ro‘yxati</h2>

<table id="ticketTable">
    <thead>
    <tr>
        <th>ID</th>
        <th>Mijoz</th>
        <th>Mavzu</th>
        <th>Status</th>
        <th>Amal</th>
    </tr>
    </thead>
    <tbody></tbody>
</table>

<script>
    const API_BASE = 'http://127.0.0.1:8000';

    async function loadTickets() {
        const res = await fetch(`${API_BASE}/api/admin/tickets`, {
            headers: {
                'X-USER-ID': 1,
                'Accept': 'application/json'
            }
        });

        const tickets = await res.json();

        let html = '';
        tickets.forEach(t => {
            html += `
            <tr>
                <td>${t.id}</td>
                <td>${t.customer.name}</td>
                <td>${t.subject}</td>
                <td>${t.status}</td>
                <td>
                    <button class="btn" onclick="updateStatus(${t.id}, 'in_progress')">Jarayonga</button>
                    <button class="btn" onclick="updateStatus(${t.id}, 'processed')">Yakunlash</button>
                </td>
            </tr>
        `;
        });

        document.querySelector('#ticketTable tbody').innerHTML = html;
    }

    async function updateStatus(id, status) {
        const formData = new FormData();
        formData.append('status', status);

        const res = await fetch(`${API_BASE}/api/admin/tickets/${id}/status`, {
            method: 'POST',
            headers: {
                'X-USER-ID': 1,
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await res.json();
        alert(data.message);
        loadTickets();
    }

    loadTickets();
</script>

</body>
</html>

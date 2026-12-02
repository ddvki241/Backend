<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна №6 — SPA Каталог маршрутизаторів</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 30px; background: #f8fafc; color: #0f172a; }
        .container { max-width: 1050px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; }
        .forms-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .card { background: #f8fafc; border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px; }
        .card h3 { margin-top: 0; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="number"], select, input[type="file"] {
            width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; background: white;
        }
        button { padding: 10px 16px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; color: white; }
        .btn-m { background: #4f46e5; }
        .btn-m:hover { background: #4338ca; }
        .btn-r { background: #10b981; }
        .btn-r:hover { background: #059669; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; vertical-align: middle; }
        th { background: #f1f5f9; }
        .img-thumb { width: 80px; height: 80px; object-fit: contain; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; padding: 4px; }
        .alert { padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; display: none; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .alert-error { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
        @media (max-width: 768px) { .forms-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>🌐 SPA Каталог: Маршрутизатори та Виробники</h2>
        <span>JSON API + Fetch (без перезавантаження)</span>
    </div>

    <div id="statusAlert" class="alert"></div>

    <div class="forms-grid">
        <!-- Форма додавання виробника -->
        <div class="card">
            <h3>➕ Додати виробника</h3>
            <form id="manufacturerForm">
                <div class="form-group">
                    <label for="manufacturerName">Назва бренду/виробника:</label>
                    <input type="text" id="manufacturerName" placeholder="Наприклад: MikroTik" required>
                </div>
                <div class="form-group">
                    <label for="manufacturerCountry">Країна походження:</label>
                    <input type="text" id="manufacturerCountry" placeholder="Наприклад: Латвія" required>
                </div>
                <button type="submit" class="btn-m">Зберегти виробника</button>
            </form>
        </div>

        <!-- Форма додавання маршрутизатора -->
        <div class="card">
            <h3>📡 Додати маршрутизатор</h3>
            <form id="routerForm">
                <div class="form-group">
                    <label for="routerModel">Модель:</label>
                    <input type="text" id="routerModel" placeholder="Наприклад: hAP ax3" required>
                </div>
                <div class="form-group">
                    <label for="routerVendor">Вендор:</label>
                    <input type="text" id="routerVendor" placeholder="Наприклад: MikroTik" required>
                </div>
                <div class="form-group">
                    <label for="routerPrice">Ціна (грн):</label>
                    <input type="number" step="0.01" min="0.01" id="routerPrice" placeholder="5400" required>
                </div>
                <div class="form-group">
                    <label for="routerManufacturer">Виробник (Довідник):</label>
                    <select id="routerManufacturer" required></select>
                </div>
                <div class="form-group">
                    <label for="routerImage">Зображення (JPG, PNG, WEBP):</label>
                    <input type="file" id="routerImage" accept="image/jpeg,image/png,image/webp">
                </div>
                <button type="submit" class="btn-r">Зберегти маршрутизатор</button>
            </form>
        </div>
    </div>

    <h3>📡 Маршрутизатори</h3>
    <table>
        <thead>
            <tr>
                <th>Фото</th>
                <th>ID</th>
                <th>Модель</th>
                <th>Вендор</th>
                <th>Ціна (грн)</th>
                <th>Виробник</th>
            </tr>
        </thead>
        <tbody id="routersTableBody">
            <tr><td colspan="6">Завантаження...</td></tr>
        </tbody>
    </table>

    <h3>🏭 Виробники (Довідник)</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Назва бренду</th>
                <th>Країна</th>
            </tr>
        </thead>
        <tbody id="manufacturersTableBody">
            <tr><td colspan="3">Завантаження...</td></tr>
        </tbody>
    </table>
</div>

<script>
function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function showAlert(message, isError = false) {
    const alertBox = document.getElementById('statusAlert');
    alertBox.textContent = message;
    alertBox.className = 'alert ' + (isError ? 'alert-error' : 'alert-success');
    alertBox.style.display = 'block';
}

// Завантаження та відображення виробників
async function loadManufacturers() {
    const response = await fetch('api.php?resource=manufacturers');
    const manufacturers = await response.json();

    const tbody = document.getElementById('manufacturersTableBody');
    const select = document.getElementById('routerManufacturer');

    if (manufacturers.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3">Записи відсутні.</td></tr>';
        select.innerHTML = '<option value="">-- Спочатку додайте виробника --</option>';
        return;
    }

    tbody.innerHTML = manufacturers.map(m => `
        <tr>
            <td><b>${m.id}</b></td>
            <td>${escapeHtml(m.name)}</td>
            <td>${escapeHtml(m.country)}</td>
        </tr>
    `).join('');

    select.innerHTML = '<option value="">-- Оберіть виробника --</option>' +
        manufacturers.map(m => `
            <option value="${m.id}">${escapeHtml(m.name)} (${escapeHtml(m.country)})</option>
        `).join('');
}

// Завантаження та відображення маршрутизаторів
async function loadRouters() {
    const response = await fetch('api.php?resource=routers');
    const routers = await response.json();

    const tbody = document.getElementById('routersTableBody');

    if (routers.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6">Записи відсутні.</td></tr>';
        return;
    }

    tbody.innerHTML = routers.map(r => `
        <tr>
            <td>
                <img src="${escapeHtml(r.image)}" alt="Router" class="img-thumb" onerror="this.src='uploads/default.png'">
            </td>
            <td><b>${r.id}</b></td>
            <td>${escapeHtml(r.model)}</td>
            <td>${escapeHtml(r.vendor)}</td>
            <td>${Number(r.price).toFixed(2)}</td>
            <td>${escapeHtml(r.manufacturer_name)}</td>
        </tr>
    `).join('');
}

// Обробник форми виробника (JSON-запит)
document.getElementById('manufacturerForm').addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        name: document.getElementById('manufacturerName').value,
        country: document.getElementById('manufacturerCountry').value
    };

    const response = await fetch('api.php?resource=manufacturers', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });

    const result = await response.json();
    if (!response.ok) {
        showAlert(result.error || 'Помилка додавання виробника', true);
        return;
    }

    event.target.reset();
    showAlert(`Виробника «${result.name}» успішно додано без перезавантаження сторінки!`);
    await loadManufacturers();
});

// Обробник форми маршрутизатора (дворівневе збереження: JSON + multipart/form-data)
document.getElementById('routerForm').addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        model: document.getElementById('routerModel').value,
        vendor: document.getElementById('routerVendor').value,
        price: Number(document.getElementById('routerPrice').value),
        manufacturerId: Number(document.getElementById('routerManufacturer').value)
    };

    // Крок 1: створення запису маршрутизатора JSON-запитом
    const createResponse = await fetch('api.php?resource=routers', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });

    const createdRouter = await createResponse.json();
    if (!createResponse.ok) {
        showAlert(createdRouter.error || 'Помилка додавання маршрутизатора', true);
        return;
    }

    // Крок 2: якщо обрано файл — окремий multipart-запит із отриманим id
    const imageInput = document.getElementById('routerImage');
    if (imageInput.files.length > 0) {
        const formData = new FormData();
        formData.append('image', imageInput.files[0]);

        const uploadResponse = await fetch(`api.php?resource=routers&action=photo&id=${createdRouter.id}`, {
            method: 'POST',
            body: formData
        });

        const uploadResult = await uploadResponse.json();
        if (!uploadResponse.ok) {
            showAlert(`Маршрутизатор створено, але фото не завантажилось: ${uploadResult.error}`, true);
            event.target.reset();
            await loadRouters();
            return;
        }
    }

    event.target.reset();
    showAlert(`Маршрутизатор «${createdRouter.model}» успішно додано!`);
    await loadRouters();
});

// Початкове завантаження списків при відкритті сторінки
loadManufacturers();
loadRouters();
</script>
</body>
</html>
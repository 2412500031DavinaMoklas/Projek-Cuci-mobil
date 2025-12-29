<script>
let selectedServices = [];
let total = 0;

// SERVICE CLICK
document.querySelectorAll('.service-card').forEach(card => {
    card.addEventListener('click', () => {

        const id    = card.dataset.id;
        const name  = card.dataset.name;
        const price = parseInt(card.dataset.price);

        const index = selectedServices.findIndex(s => s.layanan_id === id);

        if (index === -1) {
            selectedServices.push({
                layanan_id: id,
                nama_layanan: name,
                harga: price
            });
            total += price;
            card.classList.add('border-success','bg-success','bg-opacity-10');
        } else {
            total -= selectedServices[index].harga;
            selectedServices.splice(index, 1);
            card.classList.remove('border-success','bg-success','bg-opacity-10');
        }

        updateUI();
    });
});

function updateUI() {
    document.getElementById('orderItems').innerHTML =
        selectedServices.length === 0
        ? 'No services selected'
        : selectedServices.map(s => `• ${s.nama_layanan}`).join('<br>');

    document.getElementById('totalText').innerText =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('totalInput').value = total;
    document.getElementById('servicesInput').value =
        JSON.stringify(selectedServices);

    document.getElementById('selectedCount').innerText =
        selectedServices.length + ' selected';
}

// CASH
document.getElementById('cash').addEventListener('input', function () {
    const cash = parseInt(this.value || 0);
    const change = cash - total;

    document.getElementById('changeText').innerText =
        'Rp ' + Math.max(change, 0).toLocaleString('id-ID');
});

// GUEST
function setGuest() {
    document.getElementById('nama_pelanggan').value = 'Guest';
    document.getElementById('nama_pelanggan_input').value = 'Guest';
    document.getElementById('customerInfo').innerHTML =
        'Customer: <strong>Guest</strong>';
}
</script>
<script>
function setGuest() {
    document.getElementById('customerName').innerText = 'Guest';
    document.getElementById('orderCustomer').innerText = 'Guest';

    document.getElementById('memberId').value = '';
    document.getElementById('orderMemberId').value = '';

    document.getElementById('namaPelanggan').value = 'Guest';
    document.getElementById('orderNamaPelanggan').value = 'Guest';

    document.getElementById('memberSearch').value = '';
    document.getElementById('memberResult').innerHTML = '';
}

function selectMember(id, name) {
    // CUSTOMER DISPLAY
    document.getElementById('customerName').innerText = name;
    document.getElementById('orderCustomer').innerText = name;

    // HIDDEN INPUT
    document.getElementById('memberId').value = id;
    document.getElementById('orderMemberId').value = id;

    document.getElementById('namaPelanggan').value = name;
    document.getElementById('orderNamaPelanggan').value = name;

    // CLEANUP
    document.getElementById('memberResult').innerHTML = '';
    document.getElementById('memberSearch').value = name;
}
</script>

<script>
const searchInput = document.getElementById('memberSearch');
const resultBox  = document.getElementById('memberResult');

searchInput.addEventListener('keyup', function () {
    const keyword = this.value.trim();

    if (keyword.length < 2) {
        resultBox.innerHTML = '';
        return;
    }

    fetch(`<?= site_url('members/search') ?>?q=${keyword}`)
        .then(res => res.json())
        .then(data => {
            resultBox.innerHTML = '';

            if (data.length === 0) {
                resultBox.innerHTML = `
                    <div class="list-group-item text-muted">
                        Member not found
                    </div>`;
                return;
            }

            data.forEach(m => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'list-group-item list-group-item-action';
                item.innerHTML = `
                    <strong>${m.name}</strong><br>
                    <small>${m.contact}</small>
                `;
                item.onclick = () => selectMember(m.member_id, m.name);
                resultBox.appendChild(item);
            });
        });
});

function selectMember(id, name) {
    // Update tampilan kiri
    document.getElementById('customerName').innerText = name;

    // 🔥 Update CURRENT ORDER
    document.getElementById('currentCustomer').innerText = name;

    // 🔥 Update data transaksi (form)
    document.getElementById('memberId').value = id;
    document.getElementById('namaPelanggan').value = name;
    document.querySelector('#currentCustomer').innerText = name;
    // Bersihkan hasil search
    document.getElementById('memberResult').innerHTML = '';
    document.getElementById('memberSearch').value = name;
}


function setGuest() {
    document.getElementById('customerName').innerText = 'Guest';
    document.getElementById('currentCustomer').innerText = 'Guest';

    document.getElementById('memberId').value = '';
    document.getElementById('namaPelanggan').value = 'Guest';

    document.getElementById('memberResult').innerHTML = '';
    document.getElementById('memberSearch').value = '';
}

</script>

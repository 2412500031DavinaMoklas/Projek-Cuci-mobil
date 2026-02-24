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

    // Check if member is selected and has automatic discount
    const memberId = document.getElementById('memberId').value;
    const autoDiscountPercent = parseFloat(document.getElementById('autoDiscountPercent').value) || 0;
    const discountTier = parseInt(document.getElementById('discountTier').value) || 0;
    const freeWashEligible = parseInt(document.getElementById('freeWashEligible').value) || 0;

    let discountPercent = 0;
    let discountSource = '';

    let manualDiscountPercent = parseFloat(document.getElementById('discountPercent').value) || 0;

    document.getElementById('subtotalText').innerText = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('servicesInput').value =
        JSON.stringify(selectedServices);

    document.getElementById('selectedCount').innerText =
        selectedServices.length + ' selected';

    // Show free wash option only if services selected and member eligible
    const freeWashSection = document.getElementById('freeWashSection');
    const claimCheckbox = document.getElementById('claimFreeWash');
    const claimedServiceId = document.getElementById('claimedServiceId').value;

    if (selectedServices.length > 0 && memberId && freeWashEligible > 0) {
        freeWashSection.style.display = 'block';
        // Update label to show available count
        const label = freeWashSection.querySelector('label[for="claimFreeWash"]');
        label.textContent = `Claim Free Wash (${freeWashEligible} available)`;
    } else {
        freeWashSection.style.display = 'none';
        claimCheckbox.checked = false;
        document.getElementById('claimedServiceId').value = '';
    }

    // Calculate total with manual discount only first
    let tempTotal = total - (total * (manualDiscountPercent / 100));

    // Apply free wash discount if claimed
    let freeWashApplied = false;
    if (claimCheckbox.checked && claimedServiceId) {
        // Find the claimed service and subtract its price
        const claimedService = selectedServices.find(s => s.layanan_id == claimedServiceId);
        if (claimedService) {
            tempTotal = Math.max(0, tempTotal - claimedService.harga);
            freeWashApplied = true;
            // Update remaining claims display (subtract 1 from current display)
            const remainingClaims = document.getElementById('remainingClaims');
            const currentClaims = parseInt(remainingClaims.textContent) || 0;
            if (currentClaims > 0) {
                remainingClaims.textContent = currentClaims - 1;
            }
        }
    }

    // Apply automatic discount only if final total is not 0
    if (memberId && autoDiscountPercent > 0 && tempTotal > 0) {
        // Combine automatic and manual discount for members
        discountPercent = autoDiscountPercent + manualDiscountPercent;
        discountSource = ` (Point Discount: ${discountTier} points = ${autoDiscountPercent}%)`;
        // Allow manual discount input for members
        document.getElementById('discountPercent').disabled = false;
    } else {
        // Use manual discount only (for guests or when total becomes 0)
        discountPercent = manualDiscountPercent;
        discountSource = '';
        document.getElementById('discountPercent').disabled = false;
    }

    // Calculate final discount and total
    const discountAmount = total * (discountPercent / 100);
    let finalTotal = total - discountAmount;

    // Re-apply free wash if it was applied
    if (freeWashApplied && claimedServiceId) {
        const claimedService = selectedServices.find(s => s.layanan_id == claimedServiceId);
        if (claimedService) {
            finalTotal = Math.max(0, finalTotal - claimedService.harga);
        }
    }

    document.getElementById('totalText').innerText = 'Rp ' + finalTotal.toLocaleString('id-ID') + discountSource;
    document.getElementById('totalInput').value = finalTotal;
}

// DISCOUNT INPUT
document.getElementById('discountPercent').addEventListener('input', function() {
    updateUI();
});

// FREE WASH CHECKBOX
document.getElementById('claimFreeWash').addEventListener('change', function() {
    if (this.checked) {
        // Show modal to select which service to claim free wash for
        showFreeWashServiceModal();
    } else {
        // Clear claimed service and recalculate
        document.getElementById('claimedServiceId').value = '';
        updateUI();
    }
});

// CASH
document.getElementById('cash').addEventListener('input', function () {
    // Parse cash input, removing Indonesian number formatting (dots)
    const rawCash = this.value.replace(/\./g, '') || '0';
    const cash = parseInt(rawCash) || 0;
    const finalTotal = parseInt(document.getElementById('totalInput').value || 0);
    const change = cash - finalTotal;

    document.getElementById('changeText').innerText =
        'Rp ' + change.toLocaleString('id-ID');
});

// Function to toggle cash input visibility
function toggleCashSection() {
    const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
    if (selectedPayment) {
        const cashSection = document.getElementById('cashSection');
        if (selectedPayment.value === 'qris') {
            cashSection.style.display = 'none';
            // Clear cash input when switching to QRIS
            document.getElementById('cash').value = '';
            document.getElementById('changeText').innerText = 'Rp 0';
        } else {
            cashSection.style.display = 'block';
        }
    }
}

// Toggle cash input based on payment method change
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', toggleCashSection);
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', toggleCashSection);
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
                item.onclick = () => selectMember(m.member_id, m.name, m.visit || 0, m.free_wash_available || 0, m.point || 0);
                resultBox.appendChild(item);
            });
        });
});

function selectMember(id, name) {
    // Fetch latest member data from server
    fetch(`<?= site_url('members/get') ?>/${id}`)
        .then(res => res.json())
        .then(member => {
            if (member.error) {
                alert('Member not found');
                return;
            }

            // Update display
            document.getElementById('customerName').innerText = name;
            document.getElementById('currentCustomer').innerText = name;

            // Update form data
            document.getElementById('memberId').value = id;
            document.getElementById('namaPelanggan').value = name;

            // Calculate automatic discount based on points (highest tier)
            let autoDiscountPercent = 0;
            let discountTier = 0;

            if (member.point >= 300) {
                autoDiscountPercent = 75;
                discountTier = 300;
            } else if (member.point >= 200) {
                autoDiscountPercent = 50;
                discountTier = 200;
            } else if (member.point >= 100) {
                autoDiscountPercent = 25;
                discountTier = 100;
            }

            // Set automatic discount values
            document.getElementById('autoDiscountPercent').value = autoDiscountPercent;
            document.getElementById('discountTier').value = discountTier;

            // Store free wash eligibility for later use in updateUI
            document.getElementById('freeWashEligible').value = member.free_wash_available;

            // Show remaining claims in current order section
            const memberClaimsInfo = document.getElementById('memberClaimsInfo');
            const remainingClaims = document.getElementById('remainingClaims');
            if (member.free_wash_available > 0) {
                remainingClaims.textContent = member.free_wash_available;
                memberClaimsInfo.style.display = 'block';
            } else {
                memberClaimsInfo.style.display = 'none';
            }

            // Hide free wash section initially (will be shown in updateUI if services selected)
            const freeWashSection = document.getElementById('freeWashSection');
            const claimCheckbox = document.getElementById('claimFreeWash');
            freeWashSection.style.display = 'none';
            claimCheckbox.checked = false;
            document.getElementById('discountPercent').disabled = false;

            // Cleanup
            document.getElementById('memberResult').innerHTML = '';
            document.getElementById('memberSearch').value = name;

            // Update UI with automatic discount
            updateUI();
        })
        .catch(error => {
            console.error('Error fetching member data:', error);
            alert('Error loading member data');
        });
}

function claimFreeWashNow() {
    // Close modal
    const freeWashModal = bootstrap.Modal.getInstance(document.getElementById('freeWashModal'));
    freeWashModal.hide();

    // Activate free wash
    document.getElementById('claimFreeWash').checked = true;
    // Trigger the change event to update UI
    document.getElementById('claimFreeWash').dispatchEvent(new Event('change'));
}

function setGuest() {
    document.getElementById('customerName').innerText = 'Guest';
    document.getElementById('currentCustomer').innerText = 'Guest';

    document.getElementById('memberId').value = '';
    document.getElementById('namaPelanggan').value = 'Guest';

    // Reset automatic discount fields
    document.getElementById('autoDiscountPercent').value = 0;
    document.getElementById('discountTier').value = 0;

    // Hide free wash checkbox for guests
    document.getElementById('freeWashSection').style.display = 'none';
    document.getElementById('claimFreeWash').checked = false;
    document.getElementById('discountPercent').disabled = false;

    // Hide member claims info for guests
    document.getElementById('memberClaimsInfo').style.display = 'none';

    document.getElementById('memberResult').innerHTML = '';
    document.getElementById('memberSearch').value = '';

    // Update UI to remove automatic discount
    updateUI();
}
// Transaction submission and modal handling
function submitTransaction() {
    const form = document.getElementById('formTransaksi');
    const formData = new FormData(form);

    fetch("<?= site_url('transaksi/store') ?>", {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(html => {
        console.log('Response HTML:', html); // Debug log
        document.getElementById('receiptContent').innerHTML = html;
        const modal = new bootstrap.Modal(document.getElementById('receiptModal'));
        modal.show();
    })
    .catch(error => {
        console.error('Fetch error:', error); // Debug log
        alert('Error processing transaction: ' + error.message);
    });
}

function printReceipt() {
    window.print();
    window.location.href = '<?= site_url('transaksi') ?>?printed=1';
}

function closeModal() {
    window.location.href = '<?= site_url('transaksi') ?>';
}

// Function to show modal for selecting which service to claim free wash
function showFreeWashServiceModal() {
    // Filter services to only show valid ones for free wash
    const validServices = selectedServices.filter(s =>
        ['Body Wash', 'Complete Wash', 'Robotic Wash'].includes(s.nama_layanan)
    );

    if (validServices.length === 0) {
        alert('No eligible services for free wash. Only Body Wash, Complete Wash, and Robotic Wash can be claimed as free wash.');
        document.getElementById('claimFreeWash').checked = false;
        return;
    }

    // Create modal HTML
    const modalHtml = `
        <div class="modal fade" id="freeWashServiceModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Select Service for Free Wash</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Choose which service to claim as free wash:</p>
                        <div class="list-group">
                            ${validServices.map(s => `
                                <button type="button" class="list-group-item list-group-item-action"
                                        onclick="selectFreeWashService('${s.layanan_id}')">
                                    <div class="d-flex justify-content-between">
                                        <span>${s.nama_layanan}</span>
                                        <span>Rp ${s.harga.toLocaleString('id-ID')}</span>
                                    </div>
                                </button>
                            `).join('')}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Remove existing modal if present
    const existingModal = document.getElementById('freeWashServiceModal');
    if (existingModal) {
        existingModal.remove();
    }

    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('freeWashServiceModal'));
    modal.show();

    // Handle modal close without selection
    document.getElementById('freeWashServiceModal').addEventListener('hidden.bs.modal', function() {
        if (!document.getElementById('claimedServiceId').value) {
            document.getElementById('claimFreeWash').checked = false;
        }
    });
}

// Function to select a service for free wash
function selectFreeWashService(serviceId) {
    document.getElementById('claimedServiceId').value = serviceId;

    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('freeWashServiceModal'));
    modal.hide();

    // Update UI
    updateUI();
}</script>

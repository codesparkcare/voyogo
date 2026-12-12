<div class="f-main-layout" style="margin-bottom: 24px;">
    <div class="f-sidebar-nav">
        <a href="<?php echo site_url('franchise/flight'); ?>" class="f-side-link">
            <i class="fa-solid fa-plane-departure"></i>
            <span>Flight</span>
        </a>
        <a href="<?php echo site_url('franchise/hotel'); ?>" class="f-side-link">
            <i class="fa-solid fa-hotel"></i>
            <span>Hotel</span>
        </a>
        <a href="<?php echo site_url('franchise/group-tours'); ?>" class="f-side-link">
            <i class="fa-solid fa-users-rectangle"></i>
            <span><span class="f-side-text-desktop">Group Tours List</span><span class="f-side-text-mobile">Group Tours</span></span>
        </a>
        <a href="<?php echo site_url('franchise/bookings'); ?>" class="f-side-link">
            <i class="fa-solid fa-clipboard-list"></i>
            <span>My Bookings</span>
        </a>
        <a href="<?php echo site_url('franchise/hold_bookings'); ?>" class="f-side-link">
            <i class="fa-solid fa-hand-holding-dollar"></i>
            <span>Hold Bookings</span>
        </a>
        <a href="<?php echo site_url('franchise/wallet_ledger'); ?>" class="f-side-link active">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Wallet Passbook</span>
        </a>
        <a href="<?php echo site_url('franchise/logout'); ?>" class="f-side-link" style="color: #dc2626;">
            <i class="fa-solid fa-right-from-bracket" style="color: #dc2626;"></i>
            <span>Logout</span>
        </a>
    </div>
    <div class="f-main-content" style="min-width: 0; width: 100%;">
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Store Wallet Statement & Passbook</h2>
        <p style="font-size: 13px; color: #64748b;">Complete transaction ledger for wallet credits from Franchise Admin and ticket deductions.</p>
    </div>
</div>

<!-- Wallet Float Summary Card -->
<div class="wallet-summary-card" style="background: linear-gradient(135deg, #09204b 0%, #1e3a8a 100%); border-radius: 16px; padding: 28px 32px; color: #ffffff; margin-bottom: 24px; box-shadow: 0 10px 25px -5px rgba(9, 32, 75, 0.2); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
    <div style="flex: 1 1 240px;">
        <span style="font-size: 12px; font-weight: 700; color: #86efac; text-transform: uppercase; letter-spacing: 0.5px;">Available Booking Float</span>
        <div class="wallet-balance-amt" style="font-size: 36px; font-weight: 800; margin: 4px 0;">₹ <?php echo number_format($store['wallet_balance'], 2); ?></div>
        <div style="font-size: 13px; color: #cbd5e1;">
            Agent Code: <strong><?php echo htmlspecialchars($store['agent_code']); ?></strong> &bull; Agency: <strong><?php echo htmlspecialchars($store['store_name']); ?></strong>
        </div>
    </div>

    <div class="wallet-topup-box" style="text-align: right; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 12px; padding: 16px 20px; flex: 1 1 260px; max-width: 340px;">
        <div style="font-size: 12px; font-weight: 700; color: #86efac; margin-bottom: 6px;"><i class="fa-solid fa-wallet"></i> Instant Wallet Top-up</div>
        <div style="font-size: 12px; color: #e2e8f0; line-height: 1.4; margin-bottom: 12px;">
            Add funds instantly via UPI, NetBanking, or Card using Razorpay.
        </div>
        <button type="button" onclick="openAddMoneyModal()" style="background: #22c55e; color: #ffffff; border: none; border-radius: 8px; padding: 10px 18px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(34, 197, 94, 0.35);">
            <i class="fa-solid fa-plus"></i> Add Money
        </button>
    </div>
</div>

<!-- Ledger Table Card -->
<div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <div style="padding: 18px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 16px; font-weight: 700; color: #0f172a;">Transaction Passbook</h3>
        <span style="font-size: 12px; color: #64748b;">Showing last 100 transactions</span>
    </div>

    <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
    <table style="width: 100%; min-width: 680px; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <th style="padding: 12px 18px; text-align: left; font-weight: 700; color: #475569;">Date & Time</th>
                <th style="padding: 12px 18px; text-align: left; font-weight: 700; color: #475569;">Type</th>
                <th style="padding: 12px 18px; text-align: left; font-weight: 700; color: #475569;">Amount</th>
                <th style="padding: 12px 18px; text-align: left; font-weight: 700; color: #475569;">Balance Before</th>
                <th style="padding: 12px 18px; text-align: left; font-weight: 700; color: #475569;">Balance After</th>
                <th style="padding: 12px 18px; text-align: left; font-weight: 700; color: #475569;">Category</th>
                <th style="padding: 12px 18px; text-align: left; font-weight: 700; color: #475569;">Remarks / Reference</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($ledger)): ?>
            <tr>
                <td colspan="7" style="text-align: center; color: #94a3b8; padding: 36px;">
                    <i class="fa-solid fa-clock-rotate-left" style="font-size: 28px; margin-bottom: 8px; display: block; color: #cbd5e1;"></i>
                    No transactions recorded on your store wallet yet.
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($ledger as $tx): ?>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 12px 18px; color: #475569; font-size: 12.5px; white-space: nowrap;">
                    <?php echo date('d M Y, h:i A', strtotime($tx['created_at'])); ?>
                </td>
                <td style="padding: 12px 18px;">
                    <?php if ($tx['transaction_type'] === 'credit'): ?>
                    <span style="background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                        <i class="fa-solid fa-arrow-down"></i> CREDIT
                    </span>
                    <?php else: ?>
                    <span style="background: #fee2e2; color: #b91c1c; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                        <i class="fa-solid fa-arrow-up"></i> DEBIT
                    </span>
                    <?php endif; ?>
                </td>
                <td style="padding: 12px 18px;">
                    <strong style="color: <?php echo ($tx['transaction_type'] === 'credit') ? '#15803d' : '#b91c1c'; ?>; font-size: 14px;">
                        <?php echo ($tx['transaction_type'] === 'credit') ? '+' : '-'; ?> ₹ <?php echo number_format($tx['amount'], 2); ?>
                    </strong>
                </td>
                <td style="padding: 12px 18px; color: #64748b;">₹ <?php echo number_format($tx['previous_balance'], 2); ?></td>
                <td style="padding: 12px 18px;"><strong style="color: #0f172a;">₹ <?php echo number_format($tx['new_balance'], 2); ?></strong></td>
                <td style="padding: 12px 18px;">
                    <span style="background: #f1f5f9; color: #334155; font-size: 11px; font-weight: 600; padding: 2px 6px; border-radius: 4px;">
                        <?php echo htmlspecialchars($tx['reference_type']); ?>
                    </span>
                </td>
                <td style="padding: 12px 18px; color: #334155; font-size: 12.5px;">
                    <?php echo htmlspecialchars($tx['remarks']); ?>
                    <?php if (!empty($tx['reference_id'])): ?>
                    <div style="font-size: 11px; color: #0284c7;">Ref: <?php echo htmlspecialchars($tx['reference_id']); ?></div>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Money Modal -->
<div id="addMoneyModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#ffffff; border-radius:16px; width:100%; max-width:420px; padding:24px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h3 style="margin:0; font-size:18px; font-weight:800; color:#0f172a;">Add Money to Wallet</h3>
            <button type="button" onclick="closeAddMoneyModal()" style="background:none; border:none; font-size:20px; color:#64748b; cursor:pointer;">&times;</button>
        </div>

        <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:6px;">Enter Amount (INR)</label>
        <input type="number" id="topupAmount" min="100" max="500000" placeholder="e.g. 5000" style="width:100%; padding:11px 14px; border:1.5px solid #cbd5e1; border-radius:8px; font-size:15px; font-weight:700; color:#0f172a; box-sizing:border-box; margin-bottom:12px;" />

        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px;">
            <button type="button" onclick="setTopupAmount(1000)" style="padding:6px 12px; border:1px solid #cbd5e1; border-radius:6px; background:#f8fafc; font-size:12px; font-weight:600; cursor:pointer;">+ ₹1,000</button>
            <button type="button" onclick="setTopupAmount(5000)" style="padding:6px 12px; border:1px solid #cbd5e1; border-radius:6px; background:#f8fafc; font-size:12px; font-weight:600; cursor:pointer;">+ ₹5,000</button>
            <button type="button" onclick="setTopupAmount(10000)" style="padding:6px 12px; border:1px solid #cbd5e1; border-radius:6px; background:#f8fafc; font-size:12px; font-weight:600; cursor:pointer;">+ ₹10,000</button>
            <button type="button" onclick="setTopupAmount(25000)" style="padding:6px 12px; border:1px solid #cbd5e1; border-radius:6px; background:#f8fafc; font-size:12px; font-weight:600; cursor:pointer;">+ ₹25,000</button>
        </div>

        <div id="topupError" style="display:none; background:#fef2f2; color:#dc2626; padding:10px 12px; border-radius:8px; font-size:12.5px; margin-bottom:12px;"></div>

        <button type="button" id="payNowBtn" onclick="startRazorpayTopup()" style="width:100%; background:#09204b; color:#ffffff; border:none; border-radius:8px; padding:12px; font-size:14px; font-weight:700; cursor:pointer;">
            Proceed to Pay via Razorpay
        </button>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
function openAddMoneyModal() {
    document.getElementById('topupError').style.display = 'none';
    document.getElementById('addMoneyModal').style.display = 'flex';
}
function closeAddMoneyModal() {
    document.getElementById('addMoneyModal').style.display = 'none';
}
function setTopupAmount(val) {
    document.getElementById('topupAmount').value = val;
}
function showTopupError(msg) {
    var el = document.getElementById('topupError');
    el.textContent = msg;
    el.style.display = 'block';
}
function startRazorpayTopup() {
    var amount = parseFloat(document.getElementById('topupAmount').value);
    if (!amount || amount < 100 || amount > 500000) {
        showTopupError('Please enter an amount between ₹100 and ₹5,00,000.');
        return;
    }
    var btn = document.getElementById('payNowBtn');
    btn.disabled = true;
    btn.textContent = 'Creating order...';
    document.getElementById('topupError').style.display = 'none';

    var formData = new FormData();
    formData.append('amount', amount);

    fetch('<?php echo site_url('franchise/wallet_create_order'); ?>', {
        method: 'POST',
        body: formData
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
        btn.disabled = false;
        btn.textContent = 'Proceed to Pay via Razorpay';
        if (!res.status) {
            showTopupError(res.error || 'Could not initiate payment.');
            return;
        }
        var options = {
            key: res.key_id,
            amount: res.amount,
            currency: 'INR',
            name: 'Voyogo B2B Wallet',
            description: 'Franchise Wallet Top-up (<?php echo htmlspecialchars($store['agent_code']); ?>)',
            order_id: res.order_id,
            prefill: {
                name: '<?php echo htmlspecialchars($store['store_name']); ?>',
                email: '<?php echo htmlspecialchars($store['email'] ?? ''); ?>',
                contact: '<?php echo htmlspecialchars($store['phone'] ?? ''); ?>'
            },
            theme: { color: '#09204b' },
            handler: function(response) {
                var vData = new FormData();
                vData.append('razorpay_order_id', response.razorpay_order_id);
                vData.append('razorpay_payment_id', response.razorpay_payment_id);
                vData.append('razorpay_signature', response.razorpay_signature);
                vData.append('amount', amount);

                fetch('<?php echo site_url('franchise/wallet_verify_payment'); ?>', {
                    method: 'POST',
                    body: vData
                })
                .then(function(r2) { return r2.json(); })
                .then(function(vRes) {
                    if (vRes.status) {
                        window.location.reload();
                    } else {
                        showTopupError(vRes.error || 'Payment verification failed.');
                    }
                })
                .catch(function() {
                    showTopupError('Network error while verifying payment.');
                });
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    })
    .catch(function() {
        btn.disabled = false;
        btn.textContent = 'Proceed to Pay via Razorpay';
        showTopupError('Network error. Please try again.');
    });
}
</script>
<style>
@media (max-width: 640px) {
    .wallet-summary-card { padding: 20px !important; }
    .wallet-balance-amt { font-size: 28px !important; }
    .wallet-topup-box { text-align: left !important; max-width: 100% !important; width: 100% !important; }
}
</style>
    </div>
</div>

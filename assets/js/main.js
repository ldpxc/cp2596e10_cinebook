document.addEventListener('DOMContentLoaded', function () {

    const trailerModal = document.getElementById('trailerModal');
    if (trailerModal) {
        trailerModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            let trailerUrl = button.getAttribute('data-trailer') || '';
            let movieTitle = button.getAttribute('data-title') || 'Official Trailer';

            const modalTitle = document.getElementById('trailerModalTitle');
            if (modalTitle) {

                modalTitle.textContent = '';
                const icon = document.createElement('i');
                icon.className = 'fas fa-play-circle text-danger me-2';
                modalTitle.appendChild(icon);
                modalTitle.appendChild(document.createTextNode('Trailer: ' + movieTitle));
            }

            if (!/^https?:\/\//i.test(trailerUrl)) {
                trailerUrl = '';
            }
            const externalLink = document.getElementById('trailerExternalLink');
            if (externalLink) {
                externalLink.href = trailerUrl || '#';
            }

            let videoId = '';
            const match = trailerUrl.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|shorts\/|watch\?v=|watch\?.+&v=))([\w-]{11})/);
            if (match && match[1]) {
                videoId = match[1];
            }

            const iframe = document.getElementById('trailerIframe');
            const fallback = document.getElementById('trailerFallback');
            if (iframe) {
                iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
                if (videoId) {

                    const originParam = window.location.origin ? `&origin=${encodeURIComponent(window.location.origin)}` : '';
                    iframe.style.display = '';
                    if (fallback) fallback.classList.add('d-none');
                    iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&enablejsapi=1${originParam}`;
                } else {

                    iframe.src = '';
                    iframe.style.display = 'none';
                    if (fallback) fallback.classList.remove('d-none');
                }
            }
        });

        trailerModal.addEventListener('hidden.bs.modal', function () {
            const iframe = document.getElementById('trailerIframe');
            if (iframe) {
                iframe.src = '';
                iframe.style.display = '';
            }
            const fallback = document.getElementById('trailerFallback');
            if (fallback) fallback.classList.add('d-none');
        });
    }

    const seatMap = document.getElementById('seatMap');
    if (seatMap) {
        const selectedSeatsInput = document.getElementById('selectedSeatsInput');
        const selectedSeatsList = document.getElementById('selectedSeatsList');
        const totalPriceEl = document.getElementById('seatTotalPrice');
        const proceedBtn = document.getElementById('proceedFoodBtn');

        let selectedSeats = {};

        seatMap.addEventListener('click', function (e) {
            const seat = e.target.closest('.seat-item');
            if (!seat) return;

            if (seat.classList.contains('seat-booked')) {
                return;
            }
            if (seat.classList.contains('seat-held')) {
                alert('Ghế này hiện đang được khách hàng khác giữ chỗ trong lúc thanh toán. Vui lòng chọn ghế khác!');
                return;
            }
            if (seat.classList.contains('seat-maintenance')) {
                alert('Ghế này đang được nâng cấp / bảo trì, chưa thể đặt. Vui lòng chọn ghế khác!');
                return;
            }
            if (seat.classList.contains('seat-broken')) {
                alert('Ghế này đang hỏng và không thể đặt. Vui lòng chọn ghế khác!');
                return;
            }

            const seatId = seat.getAttribute('data-id');
            const code = seat.getAttribute('data-code');
            const type = seat.getAttribute('data-type');
            const price = parseFloat(seat.getAttribute('data-price'));

            if (selectedSeats[seatId]) {
                delete selectedSeats[seatId];
                seat.classList.remove('seat-selected');
            } else {

                if (Object.keys(selectedSeats).length >= 8) {
                    alert('Bạn chỉ có thể chọn tối đa 8 ghế trong một lần đặt vé!');
                    return;
                }
                selectedSeats[seatId] = { code, type, price };
                seat.classList.add('seat-selected');
            }

            updateSeatSummary();
        });

        const showtimeId = seatMap.getAttribute('data-showtime-id');
        if (showtimeId) {
            setInterval(function () {
                fetch(`index.php?c=booking&a=apiSeats&showtime_id=${showtimeId}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success && Array.isArray(data.seats)) {
                            data.seats.forEach(s => {
                                const el = seatMap.querySelector(`.seat-item[data-id="${s.id}"]`);
                                if (!el) return;

                                const isBooked = (parseInt(s.is_booked) === 1);
                                const isHeld = (parseInt(s.is_held) === 1);

                                if (isBooked) {
                                    el.classList.add('seat-booked');
                                    el.classList.remove('seat-held', 'seat-selected');
                                    if (selectedSeats[s.id]) {
                                        delete selectedSeats[s.id];
                                        updateSeatSummary();
                                        alert(`Ghế ${s.seat_code} vừa có khách thanh toán thành công! Hệ thống đã bỏ chọn ghế này.`);
                                    }
                                } else if (isHeld) {
                                    el.classList.add('seat-held');
                                    el.classList.remove('seat-selected');
                                    if (selectedSeats[s.id]) {
                                        delete selectedSeats[s.id];
                                        updateSeatSummary();
                                        alert(`Ghế ${s.seat_code} vừa được khách khác giữ chỗ trước. Vui lòng chọn ghế khác.`);
                                    }
                                } else {
                                    el.classList.remove('seat-held');
                                    if (!selectedSeats[s.id]) {
                                        el.classList.remove('seat-booked', 'seat-selected');
                                    }
                                }
                            });
                        }
                    })
                    .catch(() => {});
            }, 8000);
        }

        function updateSeatSummary() {
            const seatCodes = [];
            let total = 0;

            for (const [id, s] of Object.entries(selectedSeats)) {
                seatCodes.push(`<span class="badge bg-danger me-1 mb-1">${s.code} (${s.type})</span>`);
                total += s.price;
            }

            if (selectedSeatsList) {
                selectedSeatsList.innerHTML = seatCodes.length ? seatCodes.join(' ') : '<span class="text-light small" style="color: #cbd5e1 !important;">Chưa chọn ghế nào</span>';
            }
            if (totalPriceEl) {
                totalPriceEl.textContent = new Intl.NumberFormat('vi-VN').format(total) + ' ₫';
            }
            if (selectedSeatsInput) {
                selectedSeatsInput.value = JSON.stringify(selectedSeats);
            }
            if (proceedBtn) {
                proceedBtn.disabled = (Object.keys(selectedSeats).length === 0);
            }
        }
    }

    const foodCounters = document.querySelectorAll('.food-counter');
    if (foodCounters.length) {
        const foodTotalEl = document.getElementById('foodTotalPrice');
        const ticketTotal = parseFloat(document.getElementById('ticketTotalVal')?.value || 0);
        const grandTotalEl = document.getElementById('grandTotalPrice');

        function recalculateFoodTotal() {
            let foodTotal = 0;
            document.querySelectorAll('.food-item-row').forEach(row => {
                const qtyInput = row.querySelector('.food-qty-input');
                const price = parseFloat(row.getAttribute('data-price') || 0);
                const qty = parseInt(qtyInput.value || 0);
                foodTotal += price * qty;
            });

            if (foodTotalEl) {
                foodTotalEl.textContent = new Intl.NumberFormat('vi-VN').format(foodTotal) + ' ₫';
            }
            if (grandTotalEl) {
                grandTotalEl.textContent = new Intl.NumberFormat('vi-VN').format(ticketTotal + foodTotal) + ' ₫';
            }
        }

        foodCounters.forEach(counter => {
            const btnMinus = counter.querySelector('.btn-minus');
            const btnPlus = counter.querySelector('.btn-plus');
            const input = counter.querySelector('.food-qty-input');

            btnMinus.addEventListener('click', () => {
                let val = parseInt(input.value || 0);
                if (val > 0) {
                    input.value = val - 1;
                    recalculateFoodTotal();
                }
            });

            btnPlus.addEventListener('click', () => {
                let val = parseInt(input.value || 0);
                if (val < 10) {
                    input.value = val + 1;
                    recalculateFoodTotal();
                }
            });
        });
    }

    const applyPromoBtn = document.getElementById('applyPromoBtn');
    if (applyPromoBtn) {
        applyPromoBtn.addEventListener('click', function () {
            const promoInput = document.getElementById('promoCodeInput');
            const code = promoInput.value.trim();
            const orderAmount = parseFloat(document.getElementById('baseTotalInput').value);
            const promoMsg = document.getElementById('promoMsg');

            if (!code) {
                promoMsg.innerHTML = '<span class="text-warning">Vui lòng nhập mã khuyến mãi!</span>';
                return;
            }

            fetch(`index.php?c=booking&a=validatePromo&code=${encodeURIComponent(code)}&amount=${orderAmount}`)
                .then(res => res.json())
                .then(data => {
                    if (data.valid) {
                        promoMsg.innerHTML = `<span class="text-success"><i class="fas fa-check-circle me-1"></i>${data.message}</span>`;
                        document.getElementById('promoDiscountDisplay').textContent = '-' + new Intl.NumberFormat('vi-VN').format(data.discount) + ' ₫';
                        document.getElementById('promoDiscountInput').value = data.discount;
                        recalculateCheckoutFinal();
                    } else {
                        promoMsg.innerHTML = `<span class="text-danger"><i class="fas fa-times-circle me-1"></i>${data.message}</span>`;
                        document.getElementById('promoDiscountDisplay').textContent = '-0 ₫';
                        document.getElementById('promoDiscountInput').value = 0;
                        recalculateCheckoutFinal();
                    }
                })
                .catch(() => {
                    promoMsg.innerHTML = '<span class="text-danger">Lỗi kiểm tra mã khuyến mãi.</span>';
                });
        });
    }

    const usePointsCheckbox = document.getElementById('usePointsCheckbox');
    if (usePointsCheckbox) {
        usePointsCheckbox.addEventListener('change', function () {
            const pointsInput = document.getElementById('pointsUsedInput');
            const availablePoints = parseInt(this.getAttribute('data-points') || 0);
            const pointValue = parseInt(this.getAttribute('data-point-value') || 1000);

            if (this.checked) {
                pointsInput.value = availablePoints;
                const discount = availablePoints * pointValue;
                document.getElementById('pointsDiscountDisplay').textContent = '-' + new Intl.NumberFormat('vi-VN').format(discount) + ' ₫';
                document.getElementById('pointsDiscountInput').value = discount;
            } else {
                pointsInput.value = 0;
                document.getElementById('pointsDiscountDisplay').textContent = '-0 ₫';
                document.getElementById('pointsDiscountInput').value = 0;
            }
            recalculateCheckoutFinal();
        });
    }

    function recalculateCheckoutFinal() {
        const baseTotal = parseFloat(document.getElementById('baseTotalInput')?.value || 0);
        const promoDiscount = parseFloat(document.getElementById('promoDiscountInput')?.value || 0);
        const pointsDiscount = parseFloat(document.getElementById('pointsDiscountInput')?.value || 0);

        let finalTotal = baseTotal - promoDiscount - pointsDiscount;
        if (finalTotal < 0) finalTotal = 0;

        const finalEl = document.getElementById('finalCheckoutTotal');
        if (finalEl) {
            finalEl.textContent = new Intl.NumberFormat('vi-VN').format(finalTotal) + ' ₫';
        }

        const qrAmountEl = document.getElementById('qrAmountDisplay');
        const qrCopyBtn = document.getElementById('qrAmountCopyBtn');
        const qrImage = document.getElementById('vietqrImage');

        if (qrAmountEl) {
            qrAmountEl.textContent = new Intl.NumberFormat('vi-VN').format(finalTotal) + ' ₫';
        }
        if (qrCopyBtn) {
            qrCopyBtn.setAttribute('data-copy', finalTotal);
        }
        if (qrImage) {
            const baseUrl = qrImage.getAttribute('data-base-url') || '';
            const addInfo = qrImage.getAttribute('data-add-info') || '';
            const accountName = 'CINEBOOK%20CINEMA';
            if (baseUrl) {

                const newSrc = baseUrl + '?amount=' + Math.round(finalTotal) + '&addInfo=' + addInfo + '&accountName=' + accountName;
                qrImage.setAttribute('src', newSrc);
            } else {

                const currentSrc = qrImage.getAttribute('src') || '';
                const newSrc = currentSrc.replace(/amount=\d+/, 'amount=' + Math.round(finalTotal));
                qrImage.setAttribute('src', newSrc);
            }
        }
    }

    const holdCountdownEl = document.getElementById('holdCountdown');
    if (holdCountdownEl) {
        const expiresStr = holdCountdownEl.getAttribute('data-expires');
        if (expiresStr) {
            const expiresTime = new Date(expiresStr.replace(' ', 'T')).getTime();

            const timerInterval = setInterval(function () {
                const now = new Date().getTime();
                const distance = expiresTime - now;

                if (distance <= 0) {
                    clearInterval(timerInterval);
                    holdCountdownEl.textContent = '00:00';
                    alert('Thời gian giữ ghế tạm thời (10 phút) đã hết hạn. Ghế đã được giải phóng!');
                    window.location.href = 'index.php?c=movie&a=index';
                    return;
                }

                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                holdCountdownEl.textContent =
                    String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
            }, 1000);
        }
    }

    const paymentRadios = document.querySelectorAll('.payment-method-radio');
    const vietqrBox = document.getElementById('vietqrBox');
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            if (vietqrBox) {
                if (this.value === 'vietqr') {
                    vietqrBox.classList.remove('d-none');
                } else {
                    vietqrBox.classList.add('d-none');
                }
            }
        });
    });

    document.querySelectorAll('.copy-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const textToCopy = this.getAttribute('data-copy');
            if (textToCopy) {
                navigator.clipboard.writeText(textToCopy).then(() => {
                    const originalText = this.textContent;
                    this.textContent = '✓ Đã chép';
                    this.classList.replace('btn-outline-warning', 'btn-warning');
                    this.classList.replace('btn-outline-danger', 'btn-danger');
                    this.classList.replace('btn-outline-info', 'btn-info');
                    setTimeout(() => {
                        this.textContent = originalText;
                        this.classList.replace('btn-warning', 'btn-outline-warning');
                        this.classList.replace('btn-danger', 'btn-outline-danger');
                        this.classList.replace('btn-info', 'btn-outline-info');
                    }, 2000);
                }).catch(() => {
                    alert('Đã sao chép: ' + textToCopy);
                });
            }
        });
    });

    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (e) {
            const submitBtn = document.getElementById('btnSubmitPayment');
            const submitText = document.getElementById('btnSubmitPaymentText');
            const submitSpinner = document.getElementById('btnSubmitPaymentSpinner');

            if (submitBtn && submitBtn.disabled) {
                e.preventDefault();
                return false;
            }

            if (submitBtn && submitSpinner && submitText) {
                submitBtn.disabled = true;
                submitText.classList.add('d-none');
                submitSpinner.classList.remove('d-none');
            }
        });
    }

    const seatSelectForm = document.getElementById('seatSelectForm');
    if (seatSelectForm) {
        seatSelectForm.addEventListener('submit', function () {
            const btn = document.getElementById('proceedFoodBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang khóa ghế & chuẩn bị bắp nước...';
            }
        });
    }

    const foodForm = document.getElementById('foodForm');
    if (foodForm) {
        foodForm.addEventListener('submit', function () {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang chuyển sang thanh toán...';
            }
        });
    }
});

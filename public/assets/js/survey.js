document.addEventListener('DOMContentLoaded', function() {
	 // New script for radio button clickability
    const radioOptions = document.querySelectorAll('.radio-option');
    radioOptions.forEach(option => {
        option.addEventListener('click', function() {
            const radioInput = this.querySelector('input[type="radio"]');
            if (radioInput) {
                radioInput.checked = true;

                // Remove 'selected' class from all options in the same group
                const groupName = radioInput.name;
                document.querySelectorAll(`input[name="${groupName}"]`).forEach(input => {
                    input.closest('.radio-option').classList.remove('selected');
                });

                // Add 'selected' class to the clicked option
                this.classList.add('selected');

                // Remove error message when a radio button is selected
                const errorElement = document.getElementById(groupName + '_error');
                if (errorElement) {
                    errorElement.textContent = '';
                }
            }
        });
    });
    
    const radioInputs = document.querySelectorAll('input[type="radio"]');
    const errorModal = document.getElementById('errorModal');
    const modalButton = document.getElementById('modal-button');
    const closeBtn = document.querySelector('.close-btn');
    const modalTitle = document.querySelector('.modal-title');
    const modalMessage = document.querySelector('.modal-message');
    const form = document.getElementById('survey-form');
    
    // Check if the booking ID has already been submitted on page load
    const alreadySubmitted = document.querySelector('.container').dataset.alreadySubmitted === 'true';
    const linkStatus = document.querySelector('.container').dataset.linkStatus;

    if (alreadySubmitted) {
        modalTitle.textContent = 'แจ้งเตือน';
        modalMessage.textContent = 'คุณได้ทำแบบประเมินนี้แล้ว';
        modalButton.textContent = 'ตกลง';
        errorModal.style.display = 'flex';
        errorModal.dataset.mode = 'redirect';
    }

    if (linkStatus=='expired') {
        modalTitle.textContent = 'แจ้งเตือน';
        modalMessage.textContent = 'ลิงก์นี้หมดอายุแล้ว';
        modalButton.textContent = 'ตกลง';
        errorModal.style.display = 'flex';
        errorModal.dataset.mode = 'redirect';
    }

    // Remove error message when a radio button is selected
    radioInputs.forEach(input => {
        input.addEventListener('change', (event) => {
            const groupName = event.target.name;
            const errorElement = document.getElementById(groupName + '_error');
            if (errorElement) {
                errorElement.textContent = '';
            }
        });
    });

    // Handle form submission
    form.addEventListener('submit', function(event) {
        event.preventDefault();
        
        let formValid = true;
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

        const requiredGroups = [
            'chat_speed', 'chat_politeness', 'chat_info_accuracy', 'chat_problem_solving',
            'pickup_punctuality', 'pickup_politeness', 'pickup_explanation', 'pickup_cleanliness',
            'dropoff_punctuality', 'dropoff_politeness', 'dropoff_speed'
        ];

        requiredGroups.forEach(groupName => {
            const selected = this.querySelector(`input[name="${groupName}"]:checked`);
            const errorElement = document.getElementById(groupName + '_error');
            if (!selected) {
                formValid = false;
                if (errorElement) {
                    errorElement.textContent = 'กรุณาเลือกคะแนน';
                }
            } else {
                if (errorElement) {
                    errorElement.textContent = '';
                }
            }
        });

        if (!formValid) {
            modalTitle.textContent = 'ข้อผิดพลาด';
            modalMessage.textContent = 'กรุณาระบุคะแนนในส่วนที่ 1-3 ให้ครบถ้วน';
            modalButton.textContent = 'ตกลง';
            errorModal.style.display = 'flex';
            return;
        }
        
        // Use reCAPTCHA to get a token
        grecaptcha.ready(function() {
            grecaptcha.execute('6LeIIL8rAAAAABIzjCofhI4X7R2iI816pECeNS1G', {action: 'submit'}).then(function(token) {
                
                const formData = new FormData(form);
                formData.append('recaptcha_token', token);

                // Send the form data to the server
                fetch('/survey/submit/'+lang, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => {
                    // Handle non-OK responses
                    if (!response.ok) {
                        return response.json().then(errorData => {
                            throw new Error(errorData.message || 'Server error');
                        });
                    }
                    // Handle successful responses
                    return response.json();
                })
                .then(data => {
                    // *** โค้ดที่แก้ไข: ตรวจสอบข้อความก่อนแสดง Modal ***
                    const alreadySubmittedMessage = 'คุณได้ทำแบบประเมินนี้ไปแล้ว';
                    if (data.message && data.message.includes(alreadySubmittedMessage)) {
                        modalTitle.textContent = 'แจ้งเตือน';
                        modalMessage.textContent = alreadySubmittedMessage;
                        modalButton.textContent = 'ตกลง';
                        errorModal.style.display = 'flex';
                        errorModal.dataset.mode = 'redirect';
                        return; // Exit the function to prevent the success modal from showing
                    }

                    // This block will be executed ONLY if the message is NOT the "already submitted" message
                    modalTitle.textContent = 'สำเร็จ!';
                    modalMessage.textContent = 'ส่งแบบประเมินสำเร็จแล้ว!';
                    modalButton.textContent = 'ตกลง';
                    errorModal.dataset.mode = 'success';
                    errorModal.style.display = 'flex';
                })
                .catch(error => {
                    modalTitle.textContent = 'ข้อผิดพลาด';
                    modalMessage.textContent = 'มีข้อผิดพลาดในการส่งแบบประเมิน: ' + error.message;
                    modalButton.textContent = 'ตกลง';
                    errorModal.style.display = 'flex';
                });
            });
        });
    });

    modalButton.onclick = function() {
        if (errorModal.dataset.mode === 'redirect') {
            window.location.href = '/'; // Perform redirection
        } else if (errorModal.dataset.mode === 'success') {
            const expiryDate = new Date();
            expiryDate.setMonth(expiryDate.getMonth() + 1);
            const expiryDateString = expiryDate.toLocaleDateString('th-TH', { year: 'numeric', month: 'long', day: 'numeric' });
            
            modalTitle.textContent = 'โค้ดส่วนลดของคุณ';
            modalMessage.innerHTML = `
                <div class="fontSize18 font-weight-normal">ยินดีด้วย คุณได้รับ<span class="text-orange">โค้ดส่วนลด 200 บาท</span> ในการเช่าครั้งถัดไป<br>
                โค้ดหมดอายุวันที่: <span class="text-orange">${expiryDateString}</span><br><br>
                โค้ดจะถูกจัดเก็บในระบบสมาชิกของท่าน หากท่านไม่ได้สมัครสมาชิก<br>
                กรุณาแจ้งชื่อ-นามสกุลให้กับแอดมิน เพื่อรับโค้ดส่วนลด</div>
            `;
            modalButton.textContent = 'ปิด';
            errorModal.dataset.mode = 'discount';
        } else if (errorModal.dataset.mode === 'discount') {
            errorModal.style.display = 'none';
            window.location.href = '/'; 
        } else {
            errorModal.style.display = 'none';
        }
    };
    
    window.onclick = function(event) {
        if (event.target === errorModal && errorModal.dataset.mode !== 'success' && errorModal.dataset.mode !== 'discount') {
            errorModal.style.display = 'none';
        }
    };
});

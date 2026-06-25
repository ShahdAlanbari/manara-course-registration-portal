
<script>
document.addEventListener('DOMContentLoaded', function() {
    const langSelect = document.getElementById("language");

    langSelect.addEventListener("change", function () {
        const lang = this.value;

        if (lang === "en") {
            if (document.querySelector("h2")) document.querySelector("h2").textContent = "Create Account";
            if (document.querySelector("label[for='name']")) document.querySelector("label[for='name']").textContent = "Full Name:";
            if (document.querySelector("label[for='phone']")) document.querySelector("label[for='phone']").textContent = "Phone Number:";
            if (document.querySelector("label[for='email']")) document.querySelector("label[for='email']").textContent = "Email:";
            if (document.querySelector("label[for='password']")) document.querySelector("label[for='password']").textContent = "Password:";
            if (document.querySelector("label[for='user_type']")) document.querySelector("label[for='user_type']").textContent = "User Type:";
            if (document.querySelector("option[value='student']")) document.querySelector("option[value='student']").textContent = "Trainee";
            if (document.querySelector("option[value='instructor']")) document.querySelector("option[value='instructor']").textContent = "Instructor";
            if (document.querySelector("button[type='submit']")) document.querySelector("button[type='submit']").textContent = "Submit";
            if (document.getElementById("back-link")) document.getElementById("back-link").textContent = "Back to Login";
        } else {
            if (document.querySelector("h2")) document.querySelector("h2").textContent = "إنشاء حساب جديد";
            if (document.querySelector("label[for='name']")) document.querySelector("label[for='name']").textContent = "الاسم الكامل:";
            if (document.querySelector("label[for='phone']")) document.querySelector("label[for='phone']").textContent = "رقم الجوال:";
            if (document.querySelector("label[for='email']")) document.querySelector("label[for='email']").textContent = "البريد الإلكتروني:";
            if (document.querySelector("label[for='password']")) document.querySelector("label[for='password']").textContent = "كلمة المرور:";
            if (document.querySelector("label[for='user_type']")) document.querySelector("label[for='user_type']").textContent = "نوع المستخدم:";
            if (document.querySelector("option[value='student']")) document.querySelector("option[value='student']").textContent = "متدرب";
            if (document.querySelector("option[value='instructor']")) document.querySelector("option[value='instructor']").textContent = "مدرب";
            if (document.querySelector("button[type='submit']")) document.querySelector("button[type='submit']").textContent = "إنشاء الحساب";
            if (document.getElementById("back-link")) document.getElementById("back-link").textContent = "🔙 الرجوع إلى تسجيل الدخول";
        }
    });
});
</script>

<script>
    // Toggle password visibility for auth pages
    (function(){
        document.addEventListener('DOMContentLoaded', function(){
            const btn = document.getElementById('togglePassword');
            const pwd = document.getElementById('password');
            if(!btn || !pwd) return;
            btn.addEventListener('click', ()=>{
                if(pwd.type==='password') { pwd.type='text'; btn.textContent='🙈'; }
                else { pwd.type='password'; btn.textContent='👁️'; }
            });
        });
    })();
</script>

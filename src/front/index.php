<?php
// это положить в отдельную папку например front и запустить командой:
// php -S localhost:3000
// Для остановки: Ctrl + C в терминале
?>

<!DOCTYPE html>
<html>
<body>

<script>
    fetch('http://localhost', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ name: 'Rom' })
    })
        .then(r => r.json())
        .then(console.log)
        .catch(console.error);
</script>

<h1>Frontend test 3000</h1>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Sign Up</title>
</head>
<body>

    <h1>Buat Account Baru</h1>
    <h3>Sign Up Form</h3>

    <form action="/data" method="GET">
        <label for="firstname">First name :</label><br><br>
        <input type="text" id="firstname" name="firstname"><br><br>

        <label for="lastname">Last name :</label><br><br>
        <input type="text" id="lastname" name="lastname"><br><br>

        <label>Gender</label><br><br>
        <input type="radio" id="male" name="gender" value="male">
        <label for="male">Male</label><br>
        <input type="radio" id="female" name="gender" value="female">
        <label for="female">Female</label><br><br>

        <label for="nationality">Nationality</label><br><br>
        <select id="nationality" name="nationality">
            <option value="indonesia">Indonesia</option>
            <option value="english">English</option>
            <option value="other">Other</option>
        </select><br><br>

        <label>Language Spoken</label><br><br>
        <input type="checkbox" id="bahasa" name="language" value="indonesia">
        <label for="bahasa">Bahasa Indonesia</label><br>
        <input type="checkbox" id="english" name="language" value="english">
        <label for="english">English</label><br>
        <input type="checkbox" id="other_lang" name="language" value="other">
        <label for="other_lang">Other</label><br><br>

        <label for="bio">Bio</label><br><br>
        <textarea id="bio" name="bio" rows="10" cols="30"></textarea><br><br>

        <input type="submit" value="Sign Up">
    </form>

</body>
</html>
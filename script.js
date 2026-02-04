function signUp() {
    var f = document.getElementById("firstname");
    var l = document.getElementById("lastname");
    var e = document.getElementById("email");
    var p = document.getElementById("password");
    var m = document.getElementById("phone");
    var g = document.getElementById("gender");

    var form = new FormData();

    form.append("firstname", f.value);
    form.append("lastname", l.value);
    form.append("email", e.value);
    form.append("password", p.value);
    form.append("phone", m.value);
    form.append("gender", g.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4) {
            var text = request.responseText;
            if (text == "Success") {
                changeView();
            } else {
                document.getElementById("msg").innerHTML = text;
                document.getElementById("msgdiv").className = "d-block";
            }

        }
    }

    request.open("POST", "register.php", true);
    request.send(form);

}

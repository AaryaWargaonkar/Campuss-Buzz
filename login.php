<?php
include "db.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $pass =$_POST['password'];
    $sql=$conn->prepare("select id,password from user where name=?");
    $sql->bind_param('s',$name);
    $sql->execute();
    $sql->bind_result($id,$password);
    $sql->fetch();
    if(password_verify($pass,$password)){
        $_SESSION['name']=$name;
        $_SESSION['id']=$id;
        header("Location:dashboard.php");
    }


}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h3 class="text-center">Login With Us</h3>

                <div
                    class="container col-5 border shadow rounded p-3"
                >
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            
                        </div>

                        

                        <div class="mb-3">
                            <label for="" class="form-label">Password</label>
                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                id=""
                                placeholder=""
                            />
                        </div>
                        
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Submit
                        </button><br><br>
                        Don't have an account yet?<a  class="p-3" href="register.php"> Register here</a>
                        
                        
                    </form>
                </div>
                

        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>

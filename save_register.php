<?php

include 'db.php';

$password = md5($_POST['password']);

$sql = "INSERT INTO users(

referring_companion_id,
referring_companion_name,

adjusted_to_companion_id,
adjusted_name,

position,
title,

first_name,
last_name,

dob,
aadhaar_no,

email,
phone,

password,

pan_no,

street_address,
zip_code,
country,
state,
city,

nominee_name,
nominee_dob,
nominee_relation,

account_holder_name,
account_no,
ifsc_code,
bank_name,
branch_name,
bank_address

) VALUES (

'{$_POST['referring_companion_id']}',
'{$_POST['referring_companion_name']}',

'{$_POST['adjusted_to_companion_id']}',
'{$_POST['adjusted_name']}',

'{$_POST['position']}',
'{$_POST['title']}',

'{$_POST['first_name']}',
'{$_POST['last_name']}',

'{$_POST['dob']}',
'{$_POST['aadhaar_no']}',

'{$_POST['email']}',
'{$_POST['phone']}',

'$password',

'{$_POST['pan_no']}',

'{$_POST['street_address']}',
'{$_POST['zip_code']}',
'{$_POST['country']}',
'{$_POST['state']}',
'{$_POST['city']}',

'{$_POST['nominee_name']}',
'{$_POST['nominee_dob']}',
'{$_POST['nominee_relation']}',

'{$_POST['account_holder_name']}',
'{$_POST['account_no']}',
'{$_POST['ifsc_code']}',
'{$_POST['bank_name']}',
'{$_POST['branch_name']}',
'{$_POST['bank_address']}'
)";

if(mysqli_query($conn, $sql))
{
    $insert_id = mysqli_insert_id($conn);

    $user_id = "VVT" . (10000 + $insert_id);

    mysqli_query(
        $conn,
        "UPDATE users
         SET user_id='$user_id'
         WHERE id='$insert_id'"
    );

    ?>

<!DOCTYPE html>
<html>
<head>

<title>Registration Successful</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-body text-center">

                    <h2 class="text-success">
                        Registration Successful
                    </h2>

                    <hr>

                    <h4>Your Member ID</h4>

                    <h1 class="text-primary">
                        <?php echo $user_id; ?>
                    </h1>

                    <p>
                        Please save this Member ID.
                        You will use this ID for login.
                    </p>

                    <a href="login.php"
                       class="btn btn-primary">

                       Login Now

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>

<?php

}
else
{
echo "Error : " . mysqli_error($conn);
}
?>

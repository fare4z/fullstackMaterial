<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get details based on NRIC Number</title>
</head>

<body>

    <?php
    function extractIC($nric)
    {
        // Validation make sure user enter 12 character of IC number
        // strlen - check size string, bilangan karakter.
        if (strlen($nric) != 12) {
            return "Invalid IC Format, Please enter 12 Character Only";
        }
       
        // Extract Data
        // 050804115214
        $year = substr($nric,0,2); //05
        $month = substr($nric,2,2); //08
        $day = substr($nric,4,2); // 04

        // check gender
        $lastDigit = substr($nric, -1);
        $gender = ($lastDigit % 2 != 0) ? "Male" : "Female";
        // convert tahun
        $dob_year = ($year > 26) ? "19" . $year : "20" . $year;
        $currentYear = date("Y");
        $age = $currentYear - $dob_year;
        // Place of birth
        $kod_negeri = substr($nric,6,2);

        if (in_array($kod_negeri,['01','21', '22', '23', '24'])) {
            $negeri = "Johor";
        } elseif (in_array($kod_negeri,['11', '45', '46'])) {
            $negeri = "Terengganu";
        } elseif (in_array($kod_negeri,['03', '28', '29'])) {
            $negeri = "Kelantan";
        } else {
            $negeri = "Unknown";
        }
        return "
        <strong>IC Number : </strong> $nric <br>
        <strong>Date of Birth : </strong> $day - $month - $dob_year <br>
        <strong>Gender : </strong> $gender <br>
        <strong>Age : </strong> $age <br>
        <strong>Place of birth : </strong> $negeri <br>
        ";
    }
    echo extractIC("990804015213");

    

    ?>

</body>

</html>
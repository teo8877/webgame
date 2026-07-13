<?php
include_once 'connect.php';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

date_default_timezone_set('Asia/Ho_Chi_Minh');
if (!$conn) {
	die("KHONG THE KET NOI DEN CSDL SV1! VUI LONG KIEM TRA LAI");
} else {
	mysqli_set_charset($conn, 'utf8');
}

function connect_sv($sv) {
    global $db_host, $db_user, $db_pass, $db_name;
    global $db_host1, $db_user1, $db_pass1, $db_name1;
    global $db_host2, $db_user2, $db_pass2, $db_name2;
    global $db_host3, $db_user3, $db_pass3, $db_name3;
    global $db_host4, $db_user4, $db_pass4, $db_name4;
    global $db_host5, $db_user5, $db_pass5, $db_name5;
    global $conn; // Fallback

    static $conns = [];
    if (isset($conns[$sv])) return $conns[$sv];

    if ($sv == 1) {
        $conns[1] = $conn;
    } elseif ($sv == 2) {
        $conns[2] = mysqli_connect($db_host1, $db_user1, $db_pass1, $db_name1);
    } elseif ($sv == 3) {
        $conns[3] = mysqli_connect($db_host2, $db_user2, $db_pass2, $db_name2);
    } elseif ($sv == 4) {
        $conns[4] = mysqli_connect($db_host3, $db_user3, $db_pass3, $db_name3);
    } elseif ($sv == 5) {
        $conns[5] = mysqli_connect($db_host4, $db_user4, $db_pass4, $db_name4);
    }elseif ($sv == 6) {
        $conns[6] = mysqli_connect($db_host5, $db_user5, $db_pass5, $db_name5);
    }else {
        return null;
    }

    if ($conns[$sv] && $sv != 1) {
        mysqli_set_charset($conns[$sv], 'utf8');
    }
    return $conns[$sv];
}

function _query($sql, $target = null)
{
    global $conn;
    $db = ($target == null) ? $conn : $target;
    return mysqli_query($db, $sql);
}

function _fetch($sql, $target = null)
{
    return mysqli_fetch_array(_query($sql, $target));
}

function isset_sql($txt)
{
	global $conn;
	return mysqli_real_escape_string($conn, $txt);
}

function _insert($table, $input, $output)
{
	return "INSERT INTO $table($input) VALUES($output)";
}

function _select($select, $from, $where)
{
	return "SELECT $select FROM $from WHERE $where";
}

function _update($tabname, $input_output, $where)
{
	return "UPDATE $tabname SET $input_output WHERE $where";
}

function _console($txt)
{
	return "<script>console.log('" . htmlspecialchars($txt) . "')</script>";
}

function _alert($txt)
{
	return "<script>alert('" . htmlspecialchars($txt) . "')</script>";
}

function get_string_tinhtrangthe($tinhtrangthe)
{
	switch ($tinhtrangthe) {
		case 0:
		case 99:
			$str = '<span class="text-warning">Pending</span>';
			break;
		case 1:
			$str = '<span class="text-success">Success</span>';
			break;
		case 2:
		case 3:
			$str = '<div class="text-danger">Wrong</div>';
			break;
		default:
			$str = '<span class="text-danger">Error</span>';
			break;
	}
	return $str;
}

function nl2break($string)
{
	return str_replace(array('\r\n"', '\r', '\n'), "<br />", $string);
}

function file_get_contents_curl($url) {
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);       

    $data = curl_exec($ch);
    curl_close($ch);

    return $data;
}

function random_transaction_id($length = 6)
{
	$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$charactersLength = strlen($characters);
	$randomString = '';
	for ($i = 0; $i < $length; $i++) {
		$randomString .= $characters[rand(0, $charactersLength - 1)];
	}
	return $randomString;
}
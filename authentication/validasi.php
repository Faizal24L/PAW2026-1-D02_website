
<?php
    // validasi untuk agar inputan tidak kosong
    function cekKosong($field){
		$cek = trim($field);
		return empty($cek);
	}

    // validasi membuat topik baru tidak boleh kosong
    function valCreateTopic(&$errors, $field){
        if (cekKosong($field)){
            $errors["topic"] = "topic tidak Boleh kosong";
        }
    }
    
    // validasi balasan tidak boleh kosong
    function valReply(&$errors, $field){
        if (cekKosong($field)){
            $errors["reply"] = "Balsan tidak Boleh kosong";
        }
    }
    // validasi edit reply tidak boleh kosong
    function valEditReply(&$errors, $field){
        if (cekKosong($field)){
            $errors["reply_edit"] = "Balsan tidak Boleh kosong";
        }
    }
    
    // validasi masukan format alfabet untuk username
    function valUsername(&$errors, $field){
        $pattern = "/^[a-zA-Z ]+$/";
		
		if (cekKosong($field)){
			$errors["username"] = "Username wajib di isi!";
		}elseif(!preg_match($pattern, $field)){
			$errors["username"] = "username wajib berupa huruf ";
		}
    }

    // validasi masukan format numerik untuk nomor telepon
    function valTelepon(&$errors, $field){
        $pattern = "/^[0-9]{10,12}$/";
		
		if (cekKosong($field)){
			$errors["telepon"] = "nomor wajib di isi!";
		}elseif(!preg_match($pattern, $field)){
			$errors["telepon"] = "nomor wajib angka, setidaknya 10-12 digit";
		}
    }

    // validasi masukan format password
    function valPassword(&$errors, $field){
        $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*])[A-Za-z0-9!@#$%^&*]{8,}$/";

        if (cekKosong($field)){
            $errors["password"] = "password wajib di isi";
        } elseif (!preg_match($pattern, $field)){
            $errors["password"] = "Password minimal 8 karakter, harus memiliki huruf besar, huruf kecil, angka, dan karakter spesial";
        }
    }

    // validsi untuk masukan format tanggal untuk tanggal lahir
    function tanggalLahir(&$errors, $field){
        $tanggal_lahir = $field;
        $tahun_sekarang = date("Y");
        $tahun_lahir = date("Y", strtotime($tanggal_lahir));

        $umur = $tahun_sekarang - $tahun_lahir;

        $pattern = "/^[1-9]{4}-[0-9]{2}-[0-9]{2}$/";
        
        if (cekKosong($field)){
            $errors["tanggal_lahir"] = "tanggal lahir wajib di isi";
        } elseif(!preg_match($pattern, $field) && $umur < 18){
            $errors["tanggal_lahir"] = "tanggal lahir wajib angka dan umur wajib 18+";
        }
    }
?>
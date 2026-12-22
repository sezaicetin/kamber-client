<?
function multi_select($data, $param)
{
	$temp = explode(',', $data);
	$say = 0;
	foreach ($temp as $key => $value) 
	{
		if ($value == $param) $say++;
	}
	
	if ($say) 
	{
		return " selected ";
	} 
	else 
	{
		return null;
	}
}

function convert_date( $date, $time=false)
{
	if($time)
	{
		//return $result = date("d-m-Y H:i:s",strtotime($date));
		return $result = date("d-m-Y H:i",strtotime($date));
	}
	else
	{
		return $result = date("d-m-Y",strtotime($date));
	}
}

function id_to_csv($datas,$ids,$fieldname) //sc: ilişkili iki tablodan idleri verip karşılığı olan verileri virgülle ayrılmış olarak döner
{
	$x=explode(',',$datas);
	$temp=array();
	foreach ($ids as $key => $value) 
	{
		foreach ($x as $x_value) 
		{
			if($value['id']==$x_value)
			{
				array_push($temp,$value[$fieldname]);
			}
		}
	}
	return implode(', ',$temp);
}

function comma_seperate($loop_count,$fields,$field_value) //sc: aynı tabloda bulunan ardışık alanları virgülle ayrılmış olarak döner(Ör:tel_1,tel_2...)
{
	$temp = array();
	for ($i=1; $i <=$loop_count ; $i++) 
	{ 
		if($fields[$field_value.$i]!='')
		{
			array_push($temp,$fields[$field_value.$i]);
		}
	}
	return implode(', ',$temp);
}

function user_privileges_buttons($privilege_no,$button_type_no,$icon_class,$button_text) //yetki butonları-  yeniden düzenlenebilir
{
	/*
	$privilege_no	= yetki tablosundaki privilege_ numarası
	$button_type	= buton türü
	$icon_class		= ikon sınıfı(Ör: fas fa-print)
	$button_text	= buton yazısı

	Buton türleri:
	btn-primary = 1
	btn-success = 2
	btn-danger	= 3
	btn-warning = 4
	*/
	switch ($button_type_no) 
	{
		case '1':
			$button_type = 'btn-primary';
			break;
		
		case '2':
			$button_type = 'btn-success';
			break;
		
		case '3':
			$button_type = 'btn-danger';
			break;
		
		case '4':
			$button_type = 'btn-warning';
			break;
		
		default:
			$button_type = 'btn-primary';
			break;
	}
	if ($_SESSION['modules']['privileges'][$_POST['modul_id']][$privilege_no]=='1') 
	{
		return '<button type="button" class="btn '.$button_type.' m-1 waves-effect waves-light"><i class="'.$icon_class.'"></i>'.$button_text.'</button>';
	}
	else
	{
		return '';
	}
}
?>
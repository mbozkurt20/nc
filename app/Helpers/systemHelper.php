<?php

namespace App\Helpers;

use App\Models\Admin\Site\Components\Menu\MenuContent;
use App\Models\Admin\User;
use App\Models\Menu\Menu_content;

class systemHelper
{
    public static function arrayCombine($array1, $array2)
    {
        if ($array1 != null && $array2 != null) {
            $keys = array();
            $values = array();
            foreach ($array1 as $key => $val) {
                if (isset($val)) {
                    if (!empty(trim($val))) {
                        array_push($keys, $val);
                        array_push($values, $array2[$key]);
                    }
                }
            }
            $result = array_combine($keys, $values);
        } else {
            $result = null;
        }
        return $result;
    }

    public static function unlimited_menu($top_id, $menu_id)
    {
        $child_menu = Menu_content::where('top_menu', $top_id)->where('menu_id', $menu_id)->orderBy('order', 'ASC')->get();
        $return = "";
        if ($child_menu->count() > 0) {
            $return = "<ul>";
            foreach ($child_menu as $row) {

                if ($row->page_id != 0) {
                    $return .= '<li class="col-sm-12 menu-li" data-mcid="' . $row->id . '">
                    <a>' . $row->pageDT[0]->title . '<i class="fa fa-chevron-down" onclick="$.menu_liedit_toggle(this)" aria-hidden="true"></i></a>
                    <div class="li-edit">
                    <input type="hidden" name="upd[]" value="' . $row->id . '"/>
                    <input type="hidden" name="pageid[]" value="' . $row->page_id . '"/>
                    <input type="hidden" class="top_menu" name="top_menu[]" value="' . $row->top_menu . '"/>
                    <div class="form-group"><label class="form-control-label">Sayfa adı : </label>
                       <input type="text" placeholder="Sayfa adı" value="' . $row->name . '" required class="form-control" name="name[]">                                              </div>
                    <div class="form-group">
                      <label class="form-control-label">Sayfa url : </label>
                      <input type="text" placeholder="url" value="' . $row->url . '" required class="form-control" name="url[]">
                    </div><a class="delete-page btn btn-sm btn-danger" style="color: white"  onclick="$.menu_page_delete(this,\'' . csrf_token() . '\',\'' . url('admin/ajax') . '\')">kaldır</a></div>';
                    $return .= systemHelper::unlimited_menu($row->id, $row->menu_id);
                    $return .= '</li>';
                } else {
                    $return .= '<li class="col-sm-12 menu-li" data-mcid="' . $row->id . '"><a>' . $row->name . '<i class="fa fa-chevron-down" onclick="$.menu_liedit_toggle(this)" aria-hidden="true"></i></a><div class="li-edit"><input type="hidden" name="upd[]" value="' . $row->id . '"/><input type="hidden" name="pageid[]" value="' . $row->page_id . '"/>
                                                        <input type="hidden" class="top_menu" name="top_menu[]" value="' . $row->top_menu . '"/>
                                                        <div class="form-group"><label class="form-control-label">Sayfa adı : </label>
                                                            <input type="text" placeholder="Sayfa adı" value="' . $row->name . '" required class="form-control" name="name[]">                                              </div>
                                                        <div class="form-group">
                                                            <label class="form-control-label">Sayfa url : </label>
                                                            <input type="text" placeholder="url" value="' . $row->url . '" required class="form-control" name="url[]">
                                                        </div><a class="delete-page btn btn-sm btn-danger" style="color: white"  onclick="$.menu_page_delete(this,\'' . csrf_token() . '\',\'' . url('admin/ajax') . '\')">kaldır</a></div>';
                    $return .= systemHelper::unlimited_menu($row->id, $row->menu_id);
                    $return .= '</li>';
                }
            }
            $return .= "</ul>";

        }
        return $return;

    }

    public static  function timeConvert ( $zaman ){
        $zaman =  strtotime($zaman);
        $zaman_farki = time() - $zaman;
        $saniye = $zaman_farki;
        $dakika = round($zaman_farki/60);
        $saat = round($zaman_farki/3600);
        $gun = round($zaman_farki/86400);
        $hafta = round($zaman_farki/604800);
        $ay = round($zaman_farki/2419200);
        $yil = round($zaman_farki/29030400);
        if( $saniye < 60 ){
            if ($saniye == 0){
                return "az önce";
            } else {
                return $saniye .' saniye önce';
            }
        } else if ( $dakika < 60 ){
            return $dakika .' dakika önce';
        } else if ( $saat < 24 ){
            return $saat.' saat önce';
        } else if ( $gun < 7 ){
            return $gun .' gün önce';
        } else if ( $hafta < 4 ){
            return $hafta.' hafta önce';
        } else if ( $ay < 12 ){
            return $ay .' ay önce';
        } else {
            return $yil.' yıl önce';
        }
    }

   public static function turkishDateFormat($format, $datetime = 'now'){
        $z = date("$format", strtotime($datetime));
        $gun_dizi = array(
            'Monday'    => 'Pazartesi',
            'Tuesday'   => 'Salı',
            'Wednesday' => 'Çarşamba',
            'Thursday'  => 'Perşembe',
            'Friday'    => 'Cuma',
            'Saturday'  => 'Cumartesi',
            'Sunday'    => 'Pazar',
            'January'   => 'Ocak',
            'February'  => 'Şubat',
            'March'     => 'Mart',
            'April'     => 'Nisan',
            'May'       => 'Mayıs',
            'June'      => 'Haziran',
            'July'      => 'Temmuz',
            'August'    => 'Ağustos',
            'September' => 'Eylül',
            'October'   => 'Ekim',
            'November'  => 'Kasım',
            'December'  => 'Aralık',
            'Mon'       => 'Pts',
            'Tue'       => 'Sal',
            'Wed'       => 'Çar',
            'Thu'       => 'Per',
            'Fri'       => 'Cum',
            'Sat'       => 'Cts',
            'Sun'       => 'Paz',
            'Jan'       => 'Oca',
            'Feb'       => 'Şub',
            'Mar'       => 'Mar',
            'Apr'       => 'Nis',
            'Jun'       => 'Haz',
            'Jul'       => 'Tem',
            'Aug'       => 'Ağu',
            'Sep'       => 'Eyl',
            'Oct'       => 'Eki',
            'Nov'       => 'Kas',
            'Dec'       => 'Ara',
        );
        foreach($gun_dizi as $en => $tr){
            $z = str_replace($en, $tr, $z);
        }
        if(strpos($z, 'Mayıs') !== false && strpos($format, 'F') === false) $z = str_replace('Mayıs', 'May', $z);
        return $z;
    }
}

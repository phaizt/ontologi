<?php namespace App\Helpers;
use Sastrawi\Stemmer\StemmerFactory;
use Sastrawi\StopWordRemover\StopWordRemoverFactory;
use Legierski\AES\AES;
class Myhelper {

    /**
     * Return clean string .
     *
     * @param $string
     * @return string
     */
    public static function str_clean($string) {
        $string = str_replace('.', ' ', $string); // Replaces all spaces with hyphens.
        $string = preg_replace('/[^A-Za-z ]/', '', $string);
        $string = strtolower(trim($string));
        return  $string;
    }

    public static function preprocess($text){
        $stemmerFactory = new StemmerFactory();
        $stopwordFactory = new StopWordRemoverFactory();
        $stemmer  = $stemmerFactory->createStemmer();
        $stopword  = $stopwordFactory->createStopWordRemover();

        $result   = $stemmer->stem($text);
        $result   = $stopword->remove($result);
        return $result;
    }

    public static function permutation($data)
    {
        $data = explode(' ', ucwords($data));
        $combinatorics = new Math_Combinatorics();
        $result = $data;
        foreach($combinatorics->permutations($data, 2) as $p) {
            $p = join('_', $p);
            $result[] = ucfirst(strtolower($p));
        }
        return $result;
    }

    public static function encrypt_text($value)
    {
        $aes = new AES();
        $key = 'L0r3m1Psum';
        $param = $aes->encrypt($value, $key);
        return $param;
    }

    public static function decrypt_text($value)
    {
        $aes = new AES();
        $key = 'L0r3m1Psum';
        $param = $aes->decrypt($value, $key);
        return $param;
    }

    public static function refresh_page($message = "", $url = "")
    {
        return $message . "<script>setTimeout(function(){window.location='$url" . "?" . time() . "'}, 2000)</script>";
    }

}
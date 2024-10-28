<?php

namespace app\components;

use Yii;
use yii\base\Component;
use yii\base\Model;
use yii\helpers\Url;
use yii\web\UploadedFile;

class UploadManager extends Component
{
    public function uploadModel(Model $model, $name, $paths, $root = "@webroot/uploads")
    {
        $k1 = $model->formName();

        // print_r($_FILES[$k1]['name'][$name]);
        // exit;
        // i have 2 type of post $post and $file

        if (isset($_FILES[$k1]['name'][$name]) && $_FILES[$k1]['name'][$name]) {
            $uf = UploadedFile::getInstance($model, $name);

            $filename = Yii::getAlias($root);
            foreach ($paths as $path) {
                $filename .= \DIRECTORY_SEPARATOR . $path;
                if (!is_dir($filename)) {
                    mkdir($filename, 0777);
                }
            }
            $name =
                $uf->extension . "-" . rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999) . '.' . $uf->extension;
            $filename .= DIRECTORY_SEPARATOR . $name;

            $uf->saveAs($filename);
            $url = Url::base(true) . '/uploads/' . implode('/', $paths) . '/' . $name;

            return $url;
        }
        return null;
    }

}

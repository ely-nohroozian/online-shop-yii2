<?php
Yii::setAlias('@common', dirname(__DIR__));
Yii::setAlias('@frontend', dirname(dirname(__DIR__)) . '/frontend');
Yii::setAlias('@backend', dirname(dirname(__DIR__)) . '/backend');
Yii::setAlias('@console', dirname(dirname(__DIR__)) . '/console');
Yii::setAlias('@themes', dirname(dirname(__DIR__)) . '/themes');
Yii::setAlias('@media', dirname(dirname(__DIR__)) . '/media');
Yii::setAlias('@storage', dirname(dirname(__DIR__)) . '/storage');
Yii::setAlias('@temp', dirname(dirname(__DIR__)) . '/storage/temp/');
Yii::setAlias('@wp', dirname(dirname(__DIR__)) . '/wp');

Yii::setAlias('@api', dirname(dirname(__DIR__)) . '/api');
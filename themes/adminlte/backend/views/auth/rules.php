<?php

use common\components\Access;
use common\models\group\GroupRules;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\group\Group */

$this->title = "دسترسی ها";
$this->params['breadcrumbs'][] = ['label' => 'Groups', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

    <style>
        .checklist {
            padding-right: 30px
        }

        .checklist input[type=checkbox] {
            margin-right: -20px;
            float: right;
        }

        .panel > .panel-heading {
            font-family: yekan, 'Open Sans', sans-serif !important;
            background-image: none;
            background-color: #ccc;
            color: #000;
        }

        .panel > .panel-heading a, .panel > .panel-heading label {
            font-family: yekan, 'Open Sans', sans-serif !important;
            font-weight: 400;
            cursor: pointer;
        }
    </style>
    <div class="group-view">
        <p>
            دسترسی های گروه کاربری : <?= $group->title ?>
        </p>
        <?php $form = ActiveForm::begin(); ?>

        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
            <?php
            if (!empty($allCtrlActs)) {
                foreach ($allCtrlActs as $label => $ctr) { ?>
                    <div class="card">
                        <div class="card-header">
                            <a role="button" data-toggle="collapse" data-parent="#accordion"
                               href="#collapse-<?= md5($label) ?>" aria-expanded="true" aria-controls="collapseOne">
                                <?= yii::t('rbacdic', $label) ?>
                            </a>
                            <label style="float:left">انتخاب همه <input class="markall"
                                                                        id="markall-<?= md5($label) ?>"
                                                                        type="checkbox" name=""></label>
                        </div>
                        <div class="card-body">

                            <div class="row">
                                <?php

                                $_tmpModelRole = new GroupRules();

                                foreach ($ctr as $_c => $a) {
                                    echo '<div class="col-md-3">';
                                    $pathName = str_replace("Controller" , "" , $label) . "/" . $a;
                                    $pathName = strtolower($pathName);
                                    $rules = GroupRules::find()
                                        ->select(['path'])
                                        ->where(['=', 'group_id', $group->id])
                                        ->indexBy(['path'])
                                        ->asArray()
//                                        ->createCommand()->getRawSql();die($rules);$x
                                        ->all();



                                    if ( in_array($pathName, array_keys($rules))) {
                                        $current = GroupRules::find()->where(['=', 'group_id', $group->id])->andWhere(['path' => (str_replace("Controller" , "" , $label) . "/" . $a)])->one();
                                        $value = $current->status;

                                    } else {
                                        $value = 0;
                                    }

                                    echo $form->field($_tmpModelRole, 'path[' . lcfirst(str_replace("Controller" , "" , $label)) . '][' . lcfirst($a) . ']')->checkbox(['label' => yii::t('rbacdic', $a), 'class' => 'triswtih', 'id' => 'checkbox-role-' . uniqid(), 'value' => $value])->label(false);
                                    echo '</div>';
                                }
                                ?>
                            </div>

                        </div>
                    </div>

                <?php }

            } ?>

        </div>
        <div class="form-group">
            <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>


    </div>
<?php
$js = <<<JS
    $('.markall').click(function(){
        console.log('dd');
        _child =$(this).parents('.card:first').find(".card-body").find(":checkbox").prop('checked', $(this).is(":checked"));
    })

    $('.markall').candlestick({
        'contents': { // Options for "contents" mode
            'left': 'Left', // The left content
            'middle': 'Middle', // The middle content
            'right': 'Right', // The right content
            'swipe': false // enable the global swipe mode
        },
        'on': '1', // for on value
        'off': '-1', // for off value
        'nc': '0', // for none/default value
        afterAction: function(input, wrapper, action) {
            _child = $(input).parents('.card:first').find(".card-body");
            _checkbox = _child.find(".triswtih")
            
            _checkbox.each(function(){
                $(this).candlestick(action);
            })
            
            //.prop('checked', $(this).is(":checked"));

            //console.log(_child, "action", input, wrapper, action);
        },
        afterRendering: function(input, wrapper) {
            //console.log("ren", input, wrapper);
            // Fired after rendering element
        },
        afterOrganization: function(input, wrapper) {
            //console.log("org", input, wrapper);
            // Fired after organization method
        },
        afterSetting: function(input, wrapper, value) {

            //console.log("set", input, wrapper, value);
            // Fired after setting value
        }
    });
    $(".triswtih").candlestick({
        'on': '1', // for on value
        'off': '-1', // for off value
        'nc': '0', // for none/default value

    });

JS;
$this->registerJs($js);
//$this->registerJsFile("@web/template/assets/js/hammer.min.js", ['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->registerJsFile("@web/template/assets/js/jquery.hammer.js", ['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->registerJsFile("@web/template/assets/js/candlestick.min.js", ['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->registerCssFile("@web/template/assets/css/candlestick.min.css");
?>
<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\commands;

use app\enums\ContentStatus;
use app\enums\UserStatus;
use yii\console\Controller;
use app\models\User;
use yii\helpers\Console;

/**
 * This command echoes the first argument that you have entered.
 *
 * This command is provided as an example for you to learn how to create console commands.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class MakeController extends Controller
{
    /**
     * This command echoes what you have entered as the message.
     * @param string $message the message to be echoed.
     * @return int Exit code
     */
    public function actionUser()
    {

        $fisrtname = Console::prompt(Console::ansiFormat('FirstName : ', [Console::FG_GREEN]), ['required' => true]);
        $lastname = Console::prompt(Console::ansiFormat('LastName : ', [Console::FG_RED]), ['required' => true]);
        $phone = Console::prompt(Console::ansiFormat('Phone : ', [Console::FG_GREY]), ['required' => true]);
        $email = Console::prompt(Console::ansiFormat('Email : ', [Console::FG_YELLOW]), ['required' => true]);
        $password = Console::prompt(Console::ansiFormat('Password : ', [Console::FG_RED]), ['required' => true]);
        $type = Console::select(Console::ansiFormat('User Type : ', [Console::FG_GREEN], ['required' => true]), [
            'developer' => 'Developer',
            'master' => 'Master Admin',
        ]);

        if (Console::confirm("Create new user : $fisrtname| $lastname | $phone | $email | $password | $type")) {
            if ($fisrtname && $lastname && $phone && $email && $password && $type) {
                $user = new User();
                $user->firstname = $fisrtname;
                $user->lastname = $lastname;
                $user->phone = $phone;
                $user->email = $email;
                $user->setPassword($password);
                $user->generateAuthKey();
                $user->type = $type;
                $user->status = ContentStatus::ACTIVE->value;
                $user->created_by ='command Line';
                if ($user->save()) {
                    echo Console::ansiFormat("User Created!", [Console::FG_GREEN]) . "\n";

                } else {
                    echo Console::ansiFormat("User Creation Error : ", [Console::FG_RED]) . "\n";
                    print_r($user->errors);
                }
            }
        }
        return 0;
    }
}

<?php
namespace app\enums;

enum ProjectStatus: string{

 case START = 'start';
 case ONGOING = 'onGoing';
 case ONHOLD = 'onHold';
 case CLOSED = 'closed';
 case CANCLED = 'cancel';


}

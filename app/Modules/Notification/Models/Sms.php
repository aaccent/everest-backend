<?php

namespace App\Modules\Notification\Models;

use App\Modules\Notification\Dto\Sms\SmsDto;
use App\Modules\Notification\Enum\SmsSystemEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 *
 *
 * @property string $phone
 * @property string $message
 * @property string|SmsSystemEnum $system
 * @property string $code
 * @property string|int|null $user_id
 * @property string|null $response_message
 * @method static \Illuminate\Database\Eloquent\Builder|Sms newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Sms newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Sms query()
 * @property int $id
 * @property string $sms_system
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Sms whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sms whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sms whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sms whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sms wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sms whereResponseMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sms whereSmsSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sms whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sms whereUserId($value)
 * @mixin \Eloquent
 */
class Sms extends Model
{
    use HasFactory;

    protected $table = 'notification.sms';

    protected $fillable = [
        'phone',
        'message',
        'system',
        'code',
        'user_id',
        'response_message'
    ];

    public function toDto(): SmsDto
    {
        return new SmsDto(
            phone: $this->phone,
            message: $this->message,
            smsSystem: $this->system,
            code: (int)$this->code,
            userId: $this->user_id ?? null,
            responseMessage: $this->response_message ?? null
        );
    }
}

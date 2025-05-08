<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Contactus Entity
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $message
 * @property \Cake\I18n\DateTime|null $created
 * @property bool|null $is_read
 */
class Contactus extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'email' => true,
        'contact_reason'=>true,
        'message' => true,
        'created' => true,
        'is_read' => true,
    ];
}

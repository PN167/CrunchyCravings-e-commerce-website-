<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Contactus Model
 *
 * @method \App\Model\Entity\Contactus newEmptyEntity()
 * @method \App\Model\Entity\Contactus newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Contactus> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Contactus get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Contactus findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Contactus patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Contactus> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Contactus|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Contactus saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Contactus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Contactus>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Contactus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Contactus> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Contactus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Contactus>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Contactus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Contactus> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ContactusTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('contactus');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');
        $validator
            ->scalar('contact_reason')  // Add this validation
            ->maxLength('contact_reason', 100)
            ->requirePresence('contact_reason', 'create')
            ->notEmptyString('contact_reason', 'Please select a reason for your contact');

        $validator
            ->scalar('message')
            ->requirePresence('message', 'create')
            ->notEmptyString('message')
            ->add('message', 'wordCount', [
                'rule' => function ($value, $context) {
                    // Trim and normalize whitespace
                    $cleanValue = preg_replace('/\s+/', ' ', trim($value));
                    $words = explode(' ', $cleanValue);
                    $wordCount = count(array_filter($words, function($word) {
                        return $word !== '';
                    }));
                    return $wordCount <= 500;
                },
                'message' => 'Your message must be 500 words or fewer.'
            ]);

        $validator
            ->boolean('is_read')
            ->allowEmptyString('is_read');

        return $validator;
    }
}

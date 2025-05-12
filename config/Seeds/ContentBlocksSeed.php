<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class ContentBlocksSeed extends AbstractSeed
{
    public function run(): void
    {
        $data = [
//            [
//                'parent' => 'global',
//                'label' => 'Website Title',
//                'description' => 'Your business name displayed in browser title.',
//                'slug' => 'website-title',
//                'type' => 'text',
//                'value' => 'CrunchyCravings',
//            ],
//
//            [
//                'parent' => 'global',
//                'label' => 'Contact Phone',
//                'description' => 'Main contact phone number',
//                'slug' => 'contact-phone',
//                'type' => 'text',
//                'value' => '03 2323 2323',
//            ],
//            [
//                'parent' => 'global',
//                'label' => 'Contact Email',
//                'description' => 'Main contact email address',
//                'slug' => 'contact-email',
//                'type' => 'text',
//                'value' => 'CrunchyCravings.Melb@gmail.com',
//            ],
//            [
//                'parent' => 'global',
//                'label' => 'Address',
//                'description' => 'Physical address of your business',
//                'slug' => 'address',
//                'type' => 'text',
//                'value' => '3 CrunchyCravings Avenue, Toorak, 3142',
//            ],
//            [
//                'parent' => 'global',
//                'label' => 'Social Media - Facebook',
//                'description' => 'Facebook URL',
//                'slug' => 'social-facebook',
//                'type' => 'text',
//                'value' => 'https://facebook.com/',
//            ],
//            [
//                'parent' => 'global',
//                'label' => 'Social Media - Instagram',
//                'description' => 'Instagram URL',
//                'slug' => 'social-instagram',
//                'type' => 'text',
//                'value' => 'https://instagram.com/',
//            ],
//            [
//                'parent' => 'global',
//                'label' => 'Footer Copyright Text',
//                'description' => 'Copyright text for the footer',
//                'slug' => 'footer-copyright',
//                'type' => 'text',
//                'value' => '© 2025 CrunchyCravings - By Team 17. All rights reserved.',
//            ],
            [
                'parent' => 'global',
                'label' => 'Footer Message',
                'description' => 'Your message displayed at the bottom of pages',
                'slug' => 'footer-message',
                'type' => 'text',
                'value' => 'Middle-eastern lavosh crafted with love',
            ]
        ];

        $table = $this->table('content_blocks');
        $table->insert($data)->save();
    }
}

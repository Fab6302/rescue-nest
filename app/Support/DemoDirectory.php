<?php

namespace App\Support;

use App\Models\Entry;
use App\Models\User;

class DemoDirectory
{
    public static function seed(): void
    {
        // Never take over an existing user's email. Only an empty demo installation is seeded.
        if (User::exists()) return;
        $users = [];
        foreach (config('community.accounts') as $alias => [$name, $role]) {
            $users[$alias] = User::forceCreate([
                'name'=>$name, 'email'=>$alias.'@nest.test', 'password'=>'NestDemo!470', 'role'=>$role
            ]);
        }
        $add = function ($by, $kind, $title, $body, $area = null, $photo = null, $details = [], $parent = null) use ($users) {
            $animal = in_array($kind, ['pet','adoption','lost','found','rescue']) ? 'Cat' : null;
            if (is_int($photo)) $photo = 'gallery/cat-'.$photo.'.jpg';
            return Entry::create(compact('kind','title','body','area','photo','animal','details') + [
                'parent_id'=>$parent?->id, 'user_id'=>$users[$by]->id, 'status'=>'open',
            ]);
        };
        $pets = [];
        foreach ([
            ['Golu','Mirpur','Domestic shorthair',2,'An expert at finding the sunniest spot on the bed.'],
            ['Bagha','Banasree','Tabby',3,'Always the first to greet someone at the door.'],
            ['Dora','Uttara','Persian',1,'A curious explorer with a weakness for paper bags.'],
            ['Golu','Dhanmondi','Domestic shorthair',2,'A quiet friend who loves long window naps.'],
            ['Mew','Mirpur','Calico',3,'Loves head scratches and following people around the house.'],
            ['Peu','Gulshan','Tabby',4,'A gentle tabby with a very loud purr.'],
            ['Chini','Uttara','Persian',2,'Usually found supervising the kitchen.'],
            ['Momo','Banasree','Persian',1,'Enjoys chasing toy mice in the hallway.'],
            ['Puchku','Mirpur','Tabby',0.5,'A playful kitten who likes company.'],
            ['Mew','Mohammadpur','Calico',3,'A blanket connoisseur and expert biscuit maker.'],
        ] as $i => [$name,$area,$breed,$age,$body]) {
            $pets[] = $add($i%3 === 1 ? 'member' : 'owner','pet',$name,$body,$area,$i+1,compact('breed','age'));
        }
        $post = $add('owner','update','Golu found a new nap spot','The freshly folded sheets lasted three minutes.',null,4,[],$pets[0]);
        $comment = $add('member','comment','Comment','Does he sleep there every day?',null,null,[],$post);
        $add('owner','comment','Comment','Only on laundry day!',null,null,[],$comment);
        $add('owner','update','First day home','Dora has already explored every corner of the living room.',null,3,[],$pets[2]);
        $add('member','update','A sunny afternoon','Bagha loves watching the birds from the balcony.',null,2,[],$pets[1]);
        $listing = $add('owner','adoption','Puchku','A playful kitten looking for an indoor home.','Mirpur',9,
            ['age'=>0.5,'health'=>'Vaccinated','care'=>'Indoor home with safe windows','contact'=>'owner@nest.test']);
        $add('member','application','Adoption request','I work from home in Mirpur.',null,null,
            ['experience'=>'Two years with cats','care'=>'Secure windows and daily play'],$listing);
        $add('owner','adoption','Momo','A gentle companion for a quiet household.','Banasree',8,
            ['age'=>1.5,'health'=>'Checkup complete','care'=>'Daily brushing','contact'=>'owner@nest.test']);
        $add('member','adoption','Chini','Affectionate and comfortable around children.','Uttara',7,
            ['age'=>2,'health'=>'Vaccinated','care'=>'Regular grooming','contact'=>'member@nest.test']);
        foreach ([['Ichi Pet Shop','Banasree','Road 8, Block C'],['NextGen Pet Care','Kalshi','Lane 3'],['Paw Pantry','Mirpur','Block B, Road 2']] as $i=>[$name,$area,$address]) {
            $shop = $add('shop','shop',$name,'Neighbourhood pet supplies and accessories. Sample store.',$area,'art/shop.svg',
                ['address'=>$address,'hours'=>'10 am – 8 pm','contact'=>'shop@nest.test'] + ($i === 1 ? ['secondary_area'=>'ECB'] : []));
            $add('owner','review','Shop review','Friendly service and a good selection of toys.',null,null,['rating'=>5],$shop);
            foreach ([['Cat food','Food',350],['Tuna bites','Treats',150],['Cat litter','Litter',550],['Play ball','Toys',220]] as $j=>[$title,$category,$price]) {
                if ($i && $j%2 !== $i-1) continue;
                $add('shop','product',$title,'Ask the shop to confirm current stock.',null,'art/'.$category.'.svg',
                    ['category'=>$category,'price'=>$price+10*$i,'availability'=>$i === 2 && $j === 3 ? 'unavailable':'available'],$shop);
            }
        }
        $lost = $add('owner','lost','Mew is missing','Calico with a bright orange patch, last seen at the park.','Mirpur',5,
            ['date'=>today()->subDays(2)->toDateString(),'contact'=>'owner@nest.test']);
        $add('member','sighting','Sighting','A similar cat was resting under the bench.',null,null,
            ['date'=>today()->subDay()->toDateString(),'time'=>'16:15','place'=>'East gate'],$lost);
        $add('member','found','Tabby near the library','Small, friendly cat with white paws.','Uttara',6,
            ['date'=>today()->toDateString(),'contact'=>'member@nest.test']);
        $add('owner','rescue','Kitten by the school gate','A young kitten needs a safe ride to a shelter.','Mirpur',9,
            ['place'=>'Near the main gate','urgency'=>'urgent']);
    }
}

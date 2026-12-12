<?php

namespace VendorName\Skeleton\Commands;

use Illuminate\Console\Command;

class SkeletonCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'skeleton:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'My command';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->newLine();

        $this->components->task('Publishing Resoureces',function(){
            $this->call('vendor:publish',[
                '--tag' => 'skeleton'
            ]);
        });

        $this->components->info('skeleton installed and configured successfully.');
    }
}

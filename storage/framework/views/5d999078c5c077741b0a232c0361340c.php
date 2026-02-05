

<?php $__env->startSection('subhead'); ?>
    <title>ContactUs List</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
<link href="https://vjs.zencdn.net/8.10.0/video-js.css" rel="stylesheet" />

    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline">Calls Monitoring</h2>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <form method="GET" action="<?php echo e(route('calls.monitoring')); ?>" id="searchForm">
                    
                    <select name="astrologerId" id="astrologerId">
                        <option value="">-- Select <?php echo e(ucfirst($professionTitle)); ?> --</option>
                        <?php $__currentLoopData = $astrologers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astrologer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($astrologer->id); ?>" <?php echo e(request('astrologerId') == $astrologer->id ? 'selected' : ''); ?>>
                                <?php echo e($astrologer->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <select name="userId" id="userId">
                        <option value="">-- Select User --</option>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>" <?php echo e(request('userId') == $user->id ? 'selected' : ''); ?>>
                                <?php echo e($user->name); ?> (<?php echo e($user->contactNo); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <input type="date" name="date" id="date" value="<?php echo e(request('date')); ?>">

                   <button type="submit" class="btn btn-primary">
                        <i data-lucide="search"  class="w-4 h-4 mr-1"></i> Search
                    </button>
                
                    <button type="button" id="clearButton" class="btn btn-secondary">
                        <i data-lucide="x"  class="w-4 h-4 mr-1"></i> Clear
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php if($totalRecords > 0): ?>
        <!-- BEGIN: Data List -->
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible list-table">
            <table class="table table-report mt-2" aria-label="customer-list">
                <thead class="sticky-top">
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">Counsellor Name</th>
                        <th class="whitespace-nowrap">User Name</th>
                        <th class="whitespace-nowrap">Date</th>
                        <th class="whitespace-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody id="todo-list">
                    <?php
                        $no = 0;
                    ?>
                    <?php $__currentLoopData = $completedCalls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="intro-x">
                            <td><?php echo e(($page - 1) * 15 + ++$no); ?></td>

                            <td>
                                <div class="font-medium whitespace-nowrap">
                                    <?php echo e($clist->astrologerName ? $clist->astrologerName : $clist->contactNo); ?>

                                    
                                </div>
                            </td>
                           
                            <td>
                                <div class="font-medium whitespace-nowrap">
                                    <?php echo e($clist->Username ? $clist->Username : $clist->contactNo); ?>

                                     
                                </div>
                            </td>
                             <td>
                                <div class="font-medium whitespace-nowrap">
                                    <?php echo e($clist->created_at ? date("d-m-Y h:i a" , strtotime($clist->created_at)) : '--'); ?></div>
                            </td>

                           <td>
                                <?php
                                    $bucketname = DB::table('systemflag')->where('name', 'GoogleBucketName')->select('value')->first();
                                    $file = "https://storage.googleapis.com/{$bucketname->value}/{$clist->sId}_{$clist->channelName}.m3u8";
                                ?>
                                <?php if(!empty($clist->sId)): ?>
                                <a class="flex items-center mr-3 text-success" href="javascript:void(0);" onclick="toggleAudio('<?php echo e($clist->callId); ?>', '<?php echo e($file); ?>', this)">
                                    <span id="play-icon-<?php echo e($clist->callId); ?>">▶️</span> <span id="play-text-<?php echo e($clist->callId); ?>">Play</span>
                                </a>
                                <div id="player-container-<?php echo e($clist->callId); ?>" style="margin-top: 10px;"></div>
                                <?php else: ?>
                                <p>---</p>
                                <?php endif; ?>
                            </td>
                        
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <!-- END: Data List -->
        <!-- BEGIN: Pagination -->
        <?php if($totalRecords > 0): ?>
            <div class="d-inline text-slate-500 pagecount">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of
                <?php echo e($totalRecords); ?> entries</div>
        <?php endif; ?>
        <div class="d-inline intro-y col-span-12 addbtn ">
            <nav class="w-full sm:w-auto sm:mr-auto">
                <ul class="pagination" id="pagination">
                    <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('calls.monitoring', ['page' => $page - 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-left"></i>
                        </a>
                    </li>
                    <?php for($i = 0; $i < $totalPages; $i++): ?>
                        <li class="page-item <?php echo e($page == $i + 1 ? 'active' : ''); ?> ">
                            <a class="page-link"
                                href="<?php echo e(route('calls.monitoring', ['page' => $i + 1])); ?>"><?php echo e($i + 1); ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('calls.monitoring', ['page' => $page + 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php else: ?>
        <div class="intro-y" style="height:100%">
            <div style="display:flex;align-items:center;height:100%;">
                <div style="margin:auto">
                    <img src="/build/assets/images/nodata.png" style="height:290px" alt="noData">
                    <h3 class="text-center">No Data Available</h3>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/lucide-icons@latest/dist/lucide.min.css" rel="stylesheet">

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script src="https://vjs.zencdn.net/8.10.0/video.min.js"></script>
<!-- HLS.js for broader browser support -->
<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>

<script>
let currentPlayer = null;
let players = {};

function toggleAudio(callId, file, element) {
    console.log('Attempting to play:', file);

    // Stop any currently playing audio
    if (currentPlayer && currentPlayer !== callId) {
        stopPlayer(currentPlayer);
    }

    const container = document.getElementById(`player-container-${callId}`);
    const playIcon = document.getElementById(`play-icon-${callId}`);
    const playText = document.getElementById(`play-text-${callId}`);
    
    // If player exists, toggle play/pause
    if (players[callId]) {
        const playerData = players[callId];
        if (playerData.isPlaying) {
            // Pause
            if (playerData.type === 'videojs') {
                playerData.player.pause();
            } else {
                playerData.player.pause();
            }
            playerData.isPlaying = false;
            container.style.display = 'none';
            playIcon.textContent = '▶️';
            playText.textContent = 'Play';
            currentPlayer = null;
        } else {
            // Resume
            container.style.display = 'block';
            if (playerData.type === 'videojs') {
                playerData.player.play();
            } else {
                playerData.player.play();
            }
            playerData.isPlaying = true;
            playIcon.textContent = '⏸️';
            playText.textContent = 'Pause';
            currentPlayer = callId;
        }
        return;
    }

    // Create new player
    container.innerHTML = `
        <audio
            id="audio-player-${callId}"
            controls
            preload="auto"
            style="width: 100%; max-width: 400px;"
        ></audio>
        <div id="error-msg-${callId}" style="color: red; margin-top: 5px; display: none;"></div>
    `;

    const audioElement = document.getElementById(`audio-player-${callId}`);
    const errorMsg = document.getElementById(`error-msg-${callId}`);

    // Check if HLS is supported
    if (Hls.isSupported()) {
        console.log('Using HLS.js');
        const hls = new Hls({
            debug: false,
            enableWorker: true,
            lowLatencyMode: true,
            backBufferLength: 90
        });

        hls.loadSource(file);
        hls.attachMedia(audioElement);

        hls.on(Hls.Events.MANIFEST_PARSED, function() {
            console.log('HLS manifest parsed successfully');
            audioElement.play().then(() => {
                playIcon.textContent = '⏸️';
                playText.textContent = 'Pause';
            }).catch(err => {
                console.error('Play error:', err);
                errorMsg.textContent = 'Error: ' + err.message;
                errorMsg.style.display = 'block';
            });
        });

        hls.on(Hls.Events.ERROR, function(event, data) {
            console.error('HLS error:', data);
            if (data.fatal) {
                errorMsg.textContent = `HLS Error: ${data.type} - ${data.details}`;
                errorMsg.style.display = 'block';
                
                switch(data.type) {
                    case Hls.ErrorTypes.NETWORK_ERROR:
                        errorMsg.textContent += ' (Network issue - check CORS settings)';
                        hls.startLoad();
                        break;
                    case Hls.ErrorTypes.MEDIA_ERROR:
                        errorMsg.textContent += ' (Media error)';
                        hls.recoverMediaError();
                        break;
                    default:
                        errorMsg.textContent += ' (Fatal error)';
                        hls.destroy();
                        break;
                }
            }
        });

        players[callId] = {
            player: hls,
            element: audioElement,
            type: 'hls',
            isPlaying: true
        };

    } else if (audioElement.canPlayType('application/vnd.apple.mpegurl')) {
        // Native HLS support (Safari)
        console.log('Using native HLS support');
        audioElement.src = file;
        
        audioElement.addEventListener('error', function(e) {
            console.error('Audio error:', e);
            errorMsg.textContent = 'Error loading audio. Check CORS settings.';
            errorMsg.style.display = 'block';
        });

        audioElement.play().then(() => {
            playIcon.textContent = '⏸️';
            playText.textContent = 'Pause';
        }).catch(err => {
            console.error('Play error:', err);
            errorMsg.textContent = 'Error: ' + err.message;
            errorMsg.style.display = 'block';
        });

        players[callId] = {
            player: audioElement,
            element: audioElement,
            type: 'native',
            isPlaying: true
        };
    } else {
        errorMsg.textContent = 'HLS playback not supported in this browser';
        errorMsg.style.display = 'block';
        return;
    }

    container.style.display = 'block';
    currentPlayer = callId;
}

function stopPlayer(callId) {
    if (players[callId]) {
        const playerData = players[callId];
        if (playerData.type === 'hls') {
            playerData.player.destroy();
        } else if (playerData.type === 'native') {
            playerData.player.pause();
            playerData.player.currentTime = 0;
        }
        
        const container = document.getElementById(`player-container-${callId}`);
        if (container) {
            container.style.display = 'none';
        }
        
        const playIcon = document.getElementById(`play-icon-${callId}`);
        const playText = document.getElementById(`play-text-${callId}`);
        if (playIcon) playIcon.textContent = '▶️';
        if (playText) playText.textContent = 'Play';
        
        playerData.isPlaying = false;
    }
}

// Clean up on page unload
window.addEventListener('beforeunload', function() {
    Object.keys(players).forEach(function(callId) {
        if (players[callId] && players[callId].type === 'hls') {
            players[callId].player.destroy();
        }
    });
});
</script>

<script>
    $(window).on('load', function() {
        $('.loader').hide();
    })
</script>

<script>
    document.getElementById('clearButton').addEventListener('click', function () {
        const form = document.getElementById('searchForm');
        form.reset();
        window.location.href = "<?php echo e(route('calls.monitoring')); ?>";
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/pages/data-monitor/calls-monitoring.blade.php ENDPATH**/ ?>
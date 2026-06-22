<?php /** @var EvolutionCMS\Models\SiteModule $item */ ?>
<li>
    <div class="rTable">
        <div class="rTableRow">
            <?php if(!empty($item->isAlreadyEdit)): ?>
                <div class="lockCell">
                    <?php $rowLock = $item->alreadyEditInfo; ?>
                    <span title="<?php echo e(str_replace(['[+lasthit_df+]', '[+element_type+]'], [$rowLock['lasthit_df'], ManagerTheme::getLexicon('lock_element_type_2')], ManagerTheme::getLexicon('lock_element_editing'))); ?>" class="editResource" style="cursor:context-menu;">
                        <i class="<?php echo e($_style['icon_eye']); ?>"></i>
                    </span>&nbsp;
                </div>
            <?php endif; ?>
            <div class="mainCell elements_description">
                <span class="rTableRowTitle <?php if($item->disabled): ?> disabledPlugin <?php endif; ?>">
                    <?php if(empty($action)): ?>
                        <span class="man_el_name">
                    <?php else: ?>
                        <a class="man_el_name site_modules" target="main" data-type="site_modules" data-id="<?php echo e($item->id); ?>" data-catid="<?php echo e($item->category); ?>" href="<?php echo e($item->makeUrl($action)); ?>">
                    <?php endif; ?>
                        <?php if(empty($item->icon)): ?>
                            <i class="<?php echo e($_style['icon_module']); ?>"></i>
                        <?php else: ?>
                            <i class="<?php echo e($item->icon); ?>"></i>
                        <?php endif; ?>
                        <?php if($item->locked): ?>
                            <i class="<?php echo e($_style['icon_lock']); ?>"></i>
                        <?php endif; ?>
                        <?php echo e($item->name); ?>

                        <small>(<?php echo e($item->id); ?>)</small>
                        <span class="elements_descr">
                            <?php echo e($item->caption); ?>

                            <?php echo $item->description; ?>

                        </span>
                    <?php if(empty($action)): ?>
                        </span>
                    <?php else: ?>
                        </a>
                    <?php endif; ?>
                    <?php if(ManagerTheme::getTextDir() !== 'ltr'): ?>
                    &rlm;
                    <?php endif; ?>
                </span>
            </div>
            <div class="btnCell">
                <ul class="elements_buttonbar">
                    <?php if(evolutionCMS()->hasPermission('exec_module')): ?>
                        <li>
                            <a href="<?php echo e($item->makeUrl('actions.run')); ?>" target="main" title="<?php echo e(ManagerTheme::getLexicon('run_module')); ?>">
                                <i class="<?php echo e($_style['icon_play']); ?>"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(evolutionCMS()->hasPermission('edit_module')): ?>
                        <li>
                            <a href="<?php echo e($item->makeUrl('actions.edit')); ?>" target="main" title="<?php echo e(ManagerTheme::getLexicon('edit_resource')); ?>">
                                <i class="<?php echo e($_style['icon_edit']); ?>"></i>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:;"
                               onclick="actionDisableElement(this)"
                               title="<?php if($item->disabled): ?> <?php echo e(ManagerTheme::getLexicon('enable')); ?> <?php else: ?> <?php echo e(ManagerTheme::getLexicon('disable')); ?> <?php endif; ?>"
                               data-disabled="<?php echo e($item->disabled); ?>"
                               data-enable-href="<?php echo e($item->makeUrl('actions.enable', false, ['disabled' => 0])); ?>"
                               data-enable-title="<?php echo e(ManagerTheme::getLexicon('enable')); ?>"
                               data-enable-icon="<?php echo e($_style['icon_enable']); ?>"
                               data-disable-href="<?php echo e($item->makeUrl('actions.disable', false, ['disabled' => 1])); ?>"
                               data-disable-title="<?php echo e(ManagerTheme::getLexicon('disable')); ?>"
                               data-disable-icon="<?php echo e($_style['icon_disable']); ?>"
                            >
                                <i class="<?php if($item->disabled): ?> <?php echo e($_style['icon_enable']); ?> <?php else: ?> <?php echo e($_style['icon_disable']); ?> <?php endif; ?>"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(evolutionCMS()->hasPermission('new_module') && evolutionCMS()->hasPermission('save_module')): ?>
                        <li>
                            <a href="<?php echo e($item->makeUrl('actions.duplicate')); ?>" target="main" title="<?php echo e(ManagerTheme::getLexicon('resource_duplicate')); ?>" onclick="return confirm('<?php echo e(ManagerTheme::getLexicon('confirm_duplicate_record')); ?>')">
                                <i class="<?php echo e($_style['icon_clone']); ?>"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(evolutionCMS()->hasPermission('delete_module')): ?>
                        <li>
                            <a href="<?php echo e($item->makeUrl('actions.delete')); ?>" target="main" title="<?php echo e(ManagerTheme::getLexicon('delete')); ?>" onclick="return confirm('<?php echo e(ManagerTheme::getLexicon('confirm_delete_module')); ?>')">
                                <i class="<?php echo e($_style['icon_trash']); ?>"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</li>
<?php /**PATH /var/www/html/manager//views//page/resources/elements/module.blade.php ENDPATH**/ ?>
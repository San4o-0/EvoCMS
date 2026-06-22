<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('scripts.top'); ?>
        <script src="media/script/element-properties.js"></script>
        <script>
            var elementProperties = new ElementProperties({
                name: 'elementProperties',
                lang: {
                    parameter: '<?php echo e(ManagerTheme::getLexicon('parameter')); ?>',
                    value: '<?php echo e(ManagerTheme::getLexicon('value')); ?>',
                    set_default: '<?php echo e(ManagerTheme::getLexicon('set_default')); ?>',
                },
                icon_refresh: '<?php echo e(ManagerTheme::getStyle('icon_refresh')); ?>',
                table:'displayparams',
                tr: 'displayparamrow',
                td: 'displayparams',
            });

          var actions = {
            save: function() {
              documentDirty = false;
              form_save = true;
              document.mutate.save.click();
              saveWait('mutate');
            }, duplicate: function() {
              if (confirm('<?php echo e(ManagerTheme::getLexicon('confirm_duplicate_record')); ?>') === true) {
                documentDirty = false;
                document.location.href = "index.php?id=<?php echo e($data->getKey()); ?>&a=98";
              }
            }, delete: function() {
              if (confirm('<?php echo e(ManagerTheme::getLexicon('confirm_delete_snippet')); ?>') === true) {
                documentDirty = false;
                document.location.href = 'index.php?id=<?php echo e($data->getKey()); ?>&a=25';
              }
            }, cancel: function() {
              documentDirty = false;
              document.location.href = 'index.php?a=76&tab=3';
            }
          };

          function setTextWrap(ctrl, b)
          {
            if (!ctrl) {
              return;
            }
            ctrl.wrap = (b) ? 'soft' : 'off';
          }

          document.addEventListener('DOMContentLoaded', function() {
            var h1help = document.querySelector('h1 > .help');
            h1help.onclick = function() {
              document.querySelector('.element-edit-message').classList.toggle('show');
            };
          });

        </script>
    <?php $__env->stopPush(); ?>

    <form name="mutate" method="post" action="index.php">
        <?php echo get_by_key($events, 'OnSnipFormPrerender'); ?>

        <input type="hidden" name="a" value="24">
        <input type="hidden" name="id" value="<?php echo e($data->getKey()); ?>">
        <input type="hidden" name="mode" value="<?php echo e($action); ?>">

        <h1>
            <i class="<?php echo e($_style['icon_code']); ?>"></i>
            <?php if($data->name): ?>
                <?php echo e($data->name); ?>

                <small>(<?php echo e($data->getKey()); ?>)</small>
            <?php else: ?>
                <?php echo e(ManagerTheme::getLexicon('new_snippet')); ?>

            <?php endif; ?>
            <i class="<?php echo e($_style['icon_question_circle']); ?> help"></i>
        </h1>

        <?php echo $__env->make('manager::partials.actionButtons', $actionButtons, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="container element-edit-message">
            <div class="alert alert-info"><?php echo ManagerTheme::getLexicon('snippet_msg'); ?></div>
        </div>

        <div class="tab-pane" id="snipetPane">
            <script>
              var tpSnippet = new WebFXTabPane(document.getElementById('snipetPane'), <?php echo e(get_by_key($modx->config, 'remember_last_tab') ? 1 : 0); ?>);
            </script>

            <!-- General -->
            <div class="tab-page" id="tabSnippet">
                <h2 class="tab"><?php echo e(ManagerTheme::getLexicon('settings_general')); ?></h2>
                <script>tpSnippet.addTabPage(document.getElementById('tabSnippet'));</script>

                <div class="container container-body">
                    <?php echo $__env->make('manager::form.row', [
                        'for' => 'name',
                        'label' => ManagerTheme::getLexicon('snippet_name'),
                        'element' => '<div class="form-control-name clearfix">' .
                            ManagerTheme::view('form.inputElement', [
                                'name' => 'name',
                                'value' => $data->name,
                                'class' => 'form-control-lg',
                                'attributes' => 'onchange="documentDirty=true;" maxlength="100"'
                            ]) .
                            ($modx->hasPermission('save_role')
                            ? '<label class="custom-control" data-tooltip="' . ManagerTheme::getLexicon('lock_snippet') . "\n" . ManagerTheme::getLexicon('lock_snippet_msg') .'">' .
                             ManagerTheme::view('form.inputElement', [
                                'type' => 'checkbox',
                                'name' => 'locked',
                                'checked' => ($data->locked == 1)
                             ]) .
                             '<i class="' . $_style['icon_lock'] . '"></i>
                             </label>
                             <small class="form-text text-danger hide" id="savingMessage"></small>
                             <script>if (!document.getElementsByName(\'name\')[0].value) document.getElementsByName(\'name\')[0].focus();</script>'
                            : '') .
                            '</div>'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php echo $__env->make('manager::form.input', [
                        'name' => 'description',
                        'id' => 'description',
                        'label' => ManagerTheme::getLexicon('snippet_desc'),
                        'value' => $data->description,
                        'attributes' => 'onchange="documentDirty=true;" maxlength="255"'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php echo $__env->make('manager::form.select', [
                        'name' => 'categoryid',
                        'id' => 'categoryid',
                        'label' => ManagerTheme::getLexicon('existing_category'),
                        'value' => $data->category,
                        'first' => [
                            'text' => ''
                        ],
                        'options' => $categories->pluck('category', 'id'),
                        'attributes' => 'onchange="documentDirty=true;"'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php echo $__env->make('manager::form.input', [
                        'name' => 'newcategory',
                        'id' => 'newcategory',
                        'label' => ManagerTheme::getLexicon('new_category'),
                        'value' => (isset($data->newcategory) ? $data->newcategory : ''),
                        'attributes' => 'onchange="documentDirty=true;" maxlength="45"'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <div class="form-row">
                            <label for="disabled">
                                <?php echo $__env->make('manager::form.inputElement', [
                                    'type' => 'checkbox',
                                    'name' => 'disabled',
                                    'value' => 'on',
                                    'checked' => ($data->disabled === 1)
                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                <?php if($data->disabled == 1): ?>
                                    <span class="text-danger"><?php echo e(ManagerTheme::getLexicon('disabled')); ?></span>
                                <?php else: ?>
                                    <?php echo e(ManagerTheme::getLexicon('disabled')); ?>

                                <?php endif; ?>
                            </label>
                        </div>

                    <div class="form-row">
                        <label>
                            <?php echo $__env->make('manager::form.inputElement', [
                                'type' => 'checkbox',
                                'name' => 'parse_docblock',
                                'value' => 1,
                                'checked' => ($action == 23)
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php echo e(ManagerTheme::getLexicon('parse_docblock')); ?>

                        </label>
                        <small class="form-text text-muted"><?php echo ManagerTheme::getLexicon('parse_docblock_msg'); ?></small>
                    </div>
                </div>

                <!-- PHP text editor start -->
                <div class="navbar navbar-editor">
                    <span><?php echo e(ManagerTheme::getLexicon('snippet_code')); ?></span>
                </div>
                <div class="section-editor clearfix">
                    <?php echo $__env->make('manager::form.textareaElement', [
                        'name' => 'post',
                        'value' => (isset($data->post) ? $data->post : $data->sourceCode),
                        'class' => 'phptextarea',
                        'rows' => 20,
                        'attributes' => 'onChange="documentDirty=true;" wrap="soft"'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <!-- PHP text editor end -->
            </div>

            <!-- Config -->
            <div class="tab-page" id="tabConfig">
                <h2 class="tab"><?php echo e(ManagerTheme::getLexicon('settings_config')); ?></h2>
                <script>tpSnippet.addTabPage(document.getElementById('tabConfig'));</script>

                <div class="container container-body">
                    <div class="form-group">
                        <a href="javascript:;" class="btn btn-primary" onclick="elementProperties.setDefaults(this);return false;"><?php echo e(ManagerTheme::getLexicon('set_default_all')); ?></a>
                    </div>
                    <div id="displayparamrow">
                        <div id="displayparams"></div>
                    </div>
                </div>
            </div>

            <!-- Properties -->
            <div class="tab-page" id="tabProps">
                <h2 class="tab"><?php echo e(ManagerTheme::getLexicon('settings_properties')); ?></h2>
                <script>tpSnippet.addTabPage(document.getElementById('tabProps'));</script>

                <div class="container container-body">
                    <div class="form-group">
                        <?php echo $__env->make('manager::form.select', [
                            'name' => 'moduleguid',
                            'label' => ManagerTheme::getLexicon('import_params'),
                            'value' => $data->moduleguid,
                            'first' => [
                                'text' => ''
                            ],
                            'options' => $importParams,
                            'attributes' => 'onchange="documentDirty=true;"',
                            'comment' => ManagerTheme::getLexicon('import_params_msg')
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    <div class="form-group">
                        <a href="javascript:;" class="btn btn-primary" onclick='tpSnippet.pages[1].select();elementProperties.showParameters(this);return false;'><?php echo e(ManagerTheme::getLexicon('update_params')); ?></a>
                    </div>
                </div>

                <!-- HTML text editor start -->
                <div class="section-editor clearfix">
                    <?php echo $__env->make('manager::form.textareaElement', [
                        'name' => 'properties',
                        'value' => $data->properties,
                        'class' => 'phptextarea',
                        'rows' => 20,
                        'attributes' => 'onChange="documentDirty=true;elementProperties.showParameters(this);"'
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <!-- HTML text editor end -->
            </div>

            <!-- docBlock Info -->
            <div class="tab-page" id="tabDocBlock">
                <h2 class="tab"><?php echo e(ManagerTheme::getLexicon('information')); ?></h2>
                <script>tpSnippet.addTabPage(document.getElementById('tabDocBlock'));</script>

                <div class="container container-body">
                    <?php echo $docBlockList; ?>

                </div>
            </div>

            <input type="submit" name="save" style="display:none">

            <?php echo get_by_key($events, 'OnSnipFormRender'); ?>

        </div>
    </form>
    <script>setTimeout('elementProperties.showParameters();', 10);</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('manager::template.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/manager//views//page/snippet.blade.php ENDPATH**/ ?>
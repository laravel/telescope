<script type="text/ecmascript-6">
export default {
    data(){
        return {
            entry: null,
            batch: [],
        };
    },
}
</script>

<template>
    <preview-screen title="Redis Command Details" resource="redis" :id="$route.params.id">
        <template #summary="slotProps">
            <div class="entry-summary">
                <h2>Redis Command Details</h2>

                <div class="entry-summary-meta">
                    <span class="text-muted">{{ slotProps.entry.content.time }}ms</span>
                </div>
            </div>
        </template>

        <template #table-parameters="slotProps">
            <tr>
                <td class="table-fit text-muted">Connection</td>
                <td>
                    {{ slotProps.entry.content.connection }}
                </td>
            </tr>
        </template>

        <template #after-attributes-card="slotProps">
            <div>
                <div class="card mt-4 overflow-hidden">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link active">Command</a>
                        </li>
                    </ul>

                    <pre class="code-bg p-4 mb-0 text-white">{{ slotProps.entry.content.command }}</pre>
                </div>
            </div>
        </template>
    </preview-screen>
</template>

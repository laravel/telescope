<script type="text/ecmascript-6">
import axios from 'axios';

export default {
    data(){
        return {
            entry: null,
            batch: [],
                currentTab: 'arguments'
        };
    }
}
</script>

<template>
    <preview-screen title="Command Details" resource="commands" :id="$route.params.id" entry-point="true">
        <template #summary="slotProps">
            <div class="entry-summary">
                <h2><code>{{ slotProps.entry.content.command }}</code></h2>

                <div class="entry-summary-meta">
                    <span class="badge" :class="slotProps.entry.content.exit_code ? 'badge-danger' : 'badge-success'">
                        Exit {{ slotProps.entry.content.exit_code }}
                    </span>
                </div>
            </div>
        </template>

        <template #after-attributes-card="slotProps">
            <div>
                <div class="card mt-4 overflow-hidden">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a
                                class="nav-link"
                                :class="{ active: currentTab == 'arguments' }"
                                href="#"
                                v-on:click.prevent="currentTab = 'arguments'"
                                >Arguments</a
                            >
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link"
                                :class="{ active: currentTab == 'options' }"
                                href="#"
                                v-on:click.prevent="currentTab = 'options'"
                                >Options</a
                            >
                        </li>
                    </ul>
                    <div>
                        <div class="code-bg p-4 mb-0 text-white">
                            <copy-clipboard :data="slotProps.entry.content[currentTab]">
                                <vue-json-pretty :data="slotProps.entry.content[currentTab]"></vue-json-pretty>
                            </copy-clipboard>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <related-entries :entry="entry" :batch="batch"> </related-entries>
            </div>
        </template>
    </preview-screen>
</template>
